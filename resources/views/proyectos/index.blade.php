@extends('layouts.app')

@section('title', 'Proyectos | CODDEFFAGOLF')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Proyectos</h1>
            <p class="text-muted mb-0">Consulta y gestiona los proyectos del sistema.</p>
        </div>
        @if (in_array(Auth::user()->perfil->nombre ?? null, ['Administrador', 'Coordinador'], true))
            <a href="{{ route('proyectos.create') }}" class="btn btn-primary">Nuevo Proyecto</a>
        @endif
    </div>

    <div class="card page-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('proyectos.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-6">
                    <label for="search" class="form-label">Buscar por nombre</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nombre del proyecto">
                </div>
                <div class="col-12 col-md-4">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="planificacion" @selected(request('estado') === 'planificacion')>Planificación</option>
                        <option value="activo" @selected(request('estado') === 'activo')>Activo</option>
                        <option value="pausado" @selected(request('estado') === 'pausado')>Pausado</option>
                        <option value="finalizado" @selected(request('estado') === 'finalizado')>Finalizado</option>
                        <option value="cancelado" @selected(request('estado') === 'cancelado')>Cancelado</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card page-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Estado</th>
                            <th>Fechas</th>
                            <th>Presupuesto</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proyectos as $proyecto)
                            <tr>
                                <td class="fw-semibold">{{ $proyecto->codigo_formateado }}</td>
                                <td>{{ $proyecto->nombre }}</td>
                                <td>
                                    <span class="badge estado-{{ $proyecto->estado }}">
                                        {{ ucfirst($proyecto->estado) }}
                                    </span>
                                </td>
                                <td class="small">
                                    {{ $proyecto->fecha_inicio?->format('d/m/Y') ?? '—' }}
                                    @if ($proyecto->fecha_final)
                                        <br>al {{ $proyecto->fecha_final->format('d/m/Y') }}
                                    @endif
                                </td>
                                <td>{{ number_format((float) $proyecto->presupuesto_total, 2, '.', ',') }}</td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('proyectos.show', $proyecto) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                        @if (in_array(Auth::user()->perfil->nombre ?? null, ['Administrador', 'Coordinador'], true))
                                            <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                            <form method="POST" action="{{ route('proyectos.destroy', $proyecto) }}" class="d-inline" data-confirm="¿Desea cancelar este proyecto?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Cancelar</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No se encontraron proyectos.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $proyectos->links() }}
            </div>
        </div>
    </div>
@endsection
