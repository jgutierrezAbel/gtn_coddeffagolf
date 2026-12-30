@extends('layouts.app')

@section('title', $proyecto->codigo_formateado.' | CODDEFFAGOLF')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ $proyecto->nombre }}</h1>
            <p class="text-muted mb-0">Código: <span class="fw-semibold">{{ $proyecto->codigo_formateado }}</span></p>
        </div>
        <div class="d-flex gap-2">
            @if (in_array(Auth::user()->perfil->nombre ?? null, ['Administrador', 'Coordinador'], true))
                <a href="{{ route('proyectos.edit', $proyecto) }}" class="btn btn-primary">Editar</a>
            @endif
            <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>

    <div class="card page-card mb-4">
        <div class="card-body p-4">
            <dl class="row mb-0">
                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">
                    <span class="badge estado-{{ $proyecto->estado }}">{{ ucfirst($proyecto->estado) }}</span>
                </dd>

                <dt class="col-sm-3">Descripción</dt>
                <dd class="col-sm-9">{{ $proyecto->descripcion ?: '—' }}</dd>

                <dt class="col-sm-3">Objetivo general</dt>
                <dd class="col-sm-9">{{ $proyecto->objetivo_general ?: '—' }}</dd>

                <dt class="col-sm-3">Fecha de inicio</dt>
                <dd class="col-sm-9">{{ $proyecto->fecha_inicio?->format('d/m/Y') ?? '—' }}</dd>

                <dt class="col-sm-3">Fecha final</dt>
                <dd class="col-sm-9">{{ $proyecto->fecha_final?->format('d/m/Y') ?? '—' }}</dd>

                <dt class="col-sm-3">Presupuesto total</dt>
                <dd class="col-sm-9">{{ number_format((float) $proyecto->presupuesto_total, 2, '.', ',') }}</dd>

                <dt class="col-sm-3">Creado por</dt>
                <dd class="col-sm-9">{{ $proyecto->creador->nombre ?? '—' }}</dd>

                <dt class="col-sm-3">Fecha de registro</dt>
                <dd class="col-sm-9 mb-0">{{ $proyecto->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </dl>
        </div>
    </div>

    <div class="card page-card">
        <div class="card-header bg-transparent border-bottom">
            <h2 class="h6 fw-bold mb-0">Colaboradores asignados</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Responsabilidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($proyecto->usuarios as $colaborador)
                            <tr>
                                <td class="fw-semibold">{{ $colaborador->nombre }}</td>
                                <td>{{ $colaborador->correo }}</td>
                                <td>{{ ucfirst($colaborador->pivot->responsabilidad) }}</td>
                                <td>
                                    @if ($colaborador->pivot->estado === 'activo')
                                        <span class="badge text-bg-success">Activo</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No hay colaboradores asignados.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
