<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUsuarioRequest;
use App\Http\Requests\UpdateUsuarioRequest;
use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $query = Usuario::with('perfil')->orderBy('nombre');

        if ($search = $request->string('search')->trim()->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('nombre', 'like', "%{$search}%")
                    ->orWhere('correo', 'like', "%{$search}%");
            });
        }

        if ($perfilId = $request->integer('perfil_id')) {
            $query->where('perfil_id', $perfilId);
        }

        if ($estado = $request->string('estado')->toString()) {
            if (in_array($estado, ['activo', 'inactivo'], true)) {
                $query->where('estado', $estado);
            }
        }

        $usuarios = $query->paginate(10)->withQueryString();
        $perfiles = Perfil::orderBy('nombre')->get();

        return view('admin.usuarios.index', compact('usuarios', 'perfiles'));
    }

    public function create(): View
    {
        $perfiles = Perfil::orderBy('nombre')->get();

        return view('admin.usuarios.create', compact('perfiles'));
    }

    public function store(StoreUsuarioRequest $request): RedirectResponse
    {
        $data = $request->validated();
        Usuario::create($data);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function show(Usuario $usuario): View
    {
        $usuario->load('perfil');

        return view('admin.usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario): View
    {
        $perfiles = Perfil::orderBy('nombre')->get();

        return view('admin.usuarios.edit', compact('usuario', 'perfiles'));
    }

    public function update(UpdateUsuarioRequest $request, Usuario $usuario): RedirectResponse
    {
        $data = $request->validated();

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $usuario->update($data);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(Usuario $usuario): RedirectResponse
    {
        if (Auth::id() === $usuario->id) {
            return back()->with('error', 'No puede eliminar su propia cuenta.');
        }

        $usuario->estado = 'inactivo';
        $usuario->save();
        $usuario->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario desactivado correctamente.');
    }

    public function toggleEstado(Usuario $usuario): RedirectResponse
    {
        if (Auth::id() === $usuario->id) {
            return back()->with('error', 'No puede cambiar su propio estado.');
        }

        $usuario->estado = $usuario->estado === 'activo' ? 'inactivo' : 'activo';
        $usuario->save();

        return back()->with('success', 'Estado del usuario actualizado correctamente.');
    }
}
