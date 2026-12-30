<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProyectoController extends Controller
{
    private const ESTADOS = ['planificacion', 'activo', 'pausado', 'finalizado', 'cancelado'];

    private const RESPONSABILIDADES = ['coordinador', 'responsable'];

    public function index(Request $request): View
    {
        $perfilNombre = Auth::user()->perfil->nombre ?? null;

        $query = Proyecto::with(['creador', 'usuarios.perfil'])->orderByDesc('id');

        if ($perfilNombre === 'Responsable') {
            $query->whereHas('usuarios', function ($q) {
                $q->where('usuarios.id', Auth::id())
                    ->where('proyecto_usuario.estado', 'activo');
            });
        }

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where('nombre', 'like', "%{$search}%");
        }

        if ($estado = $request->string('estado')->toString()) {
            if (in_array($estado, self::ESTADOS, true)) {
                $query->where('estado', $estado);
            }
        }

        $proyectos = $query->paginate(10)->withQueryString();

        return view('proyectos.index', compact('proyectos'));
    }

    public function create(): View
    {
        $colaboradores = $this->colaboradoresDisponibles();
        $estados = self::ESTADOS;

        return view('proyectos.create', compact('colaboradores', 'estados'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validarProyecto($request);
        $data['creado_por'] = Auth::id();

        $proyecto = Proyecto::create($data);
        $this->sincronizarColaboradores($proyecto, $request->input('usuarios', []), true);

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto creado correctamente.');
    }

    public function show(Proyecto $proyecto): View
    {
        $proyecto->load(['creador', 'usuarios.perfil']);

        if ($this->responsableSinAcceso($proyecto)) {
            abort(403, 'No autorizado.');
        }

        return view('proyectos.show', compact('proyecto'));
    }

    public function edit(Proyecto $proyecto): View
    {
        $colaboradores = $this->colaboradoresDisponibles();
        $asignados = $proyecto->usuarios()->with('perfil')->wherePivot('estado', 'activo')->get();
        $estados = self::ESTADOS;

        return view('proyectos.edit', compact('proyecto', 'colaboradores', 'asignados', 'estados'));
    }

    public function update(Request $request, Proyecto $proyecto): RedirectResponse
    {
        $data = $this->validarProyecto($request);

        $proyecto->update($data);
        $this->sincronizarColaboradores($proyecto, $request->input('usuarios', []));

        return redirect()
            ->route('proyectos.show', $proyecto)
            ->with('success', 'Proyecto actualizado correctamente.');
    }

    public function destroy(Proyecto $proyecto): RedirectResponse
    {
        $proyecto->update(['estado' => 'cancelado']);

        return redirect()
            ->route('proyectos.index')
            ->with('success', 'Proyecto cancelado correctamente.');
    }

    private function validarProyecto(Request $request): array
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:200'],
            'descripcion' => ['nullable', 'string'],
            'objetivo_general' => ['nullable', 'string'],
            'fecha_inicio' => ['nullable', 'date'],
            'fecha_final' => ['nullable', 'date', 'after_or_equal:fecha_inicio'],
            'presupuesto_total' => ['nullable', 'numeric', 'min:0'],
            'estado' => ['required', Rule::in(self::ESTADOS)],
            'usuarios' => ['nullable', 'array'],
            'usuarios.*.id' => [
                'required',
                'integer',
                'distinct',
                function ($attribute, $value, $fail): void {
                    $usuario = Usuario::with('perfil')->find($value);

                    if (! $usuario || ! in_array($usuario->perfil?->nombre, ['Coordinador', 'Responsable'], true)) {
                        $fail('El colaborador seleccionado no es válido.');
                    } elseif ($usuario->estado !== 'activo') {
                        $fail('El colaborador seleccionado no está activo.');
                    }
                },
            ],
            'usuarios.*.responsabilidad' => ['required', Rule::in(self::RESPONSABILIDADES)],
        ], [
            'nombre.required' => 'El nombre del proyecto es obligatorio.',
            'nombre.max' => 'El nombre no puede superar los 200 caracteres.',
            'fecha_inicio.date' => 'La fecha de inicio no es válida.',
            'fecha_final.date' => 'La fecha final no es válida.',
            'fecha_final.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha de inicio.',
            'presupuesto_total.numeric' => 'El presupuesto debe ser un número.',
            'presupuesto_total.min' => 'El presupuesto no puede ser negativo.',
            'estado.required' => 'El estado es obligatorio.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'usuarios.*.id.distinct' => 'Un mismo colaborador no puede agregarse dos veces.',
            'usuarios.*.responsabilidad.required' => 'Seleccione la responsabilidad del colaborador.',
            'usuarios.*.responsabilidad.in' => 'La responsabilidad seleccionada no es válida.',
        ]);

        $validated['presupuesto_total'] ??= 0;

        return $validated;
    }

    private function sincronizarColaboradores(Proyecto $proyecto, mixed $usuariosInput, bool $forzarCreadorCoordinador = false): void
    {
        $usuarios = is_array($usuariosInput) ? $usuariosInput : [];
        $sync = [];
        $hoy = now()->toDateString();
        $existentes = $proyecto->usuarios()->pluck('proyecto_usuario.fecha_asignacion', 'usuarios.id');

        foreach ($usuarios as $item) {
            $id = (int) ($item['id'] ?? 0);

            if ($id <= 0) {
                continue;
            }

            $sync[$id] = [
                'responsabilidad' => $item['responsabilidad'] ?? 'responsable',
                'fecha_asignacion' => $existentes[$id] ?? $hoy,
                'estado' => 'activo',
            ];
        }

        if ($forzarCreadorCoordinador && (Auth::user()->perfil->nombre ?? null) === 'Coordinador') {
            $id = Auth::id();

            if (! isset($sync[$id])) {
                $sync[$id] = [
                    'responsabilidad' => 'coordinador',
                    'fecha_asignacion' => $hoy,
                    'estado' => 'activo',
                ];
            }
        }

        $proyecto->usuarios()->sync($sync);
    }

    private function colaboradoresDisponibles()
    {
        return Usuario::with('perfil')
            ->where('estado', 'activo')
            ->whereHas('perfil', function ($q) {
                $q->whereIn('nombre', ['Coordinador', 'Responsable']);
            })
            ->orderBy('nombre')
            ->get();
    }

    private function responsableSinAcceso(Proyecto $proyecto): bool
    {
        if ((Auth::user()->perfil->nombre ?? null) !== 'Responsable') {
            return false;
        }

        $asignacion = $proyecto->usuarios->firstWhere('id', Auth::id());

        return ! $asignacion || $asignacion->pivot->estado !== 'activo';
    }
}
