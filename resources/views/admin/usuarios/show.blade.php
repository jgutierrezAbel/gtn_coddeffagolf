@extends('layouts.app')

@section('title', 'Detalle de Usuario | CODDEFFAGOLF')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Detalle de Usuario</h1>
            <p class="text-muted mb-0">Información de la cuenta.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-primary">Editar</a>
            <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Volver</a>
        </div>
    </div>

    <div class="card page-card">
        <div class="card-body p-4">
            <dl class="row mb-0">
                <dt class="col-sm-3">Nombre</dt>
                <dd class="col-sm-9">{{ $usuario->nombre }}</dd>

                <dt class="col-sm-3">Correo</dt>
                <dd class="col-sm-9">{{ $usuario->correo }}</dd>

                <dt class="col-sm-3">Perfil</dt>
                <dd class="col-sm-9">{{ $usuario->perfil->nombre ?? 'Sin perfil' }}</dd>

                <dt class="col-sm-3">Estado</dt>
                <dd class="col-sm-9">
                    @if ($usuario->estado === 'activo')
                        <span class="badge text-bg-success">Activo</span>
                    @else
                        <span class="badge text-bg-secondary">Inactivo</span>
                    @endif
                </dd>

                <dt class="col-sm-3">Fecha de creación</dt>
                <dd class="col-sm-9">{{ $usuario->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>

                <dt class="col-sm-3">Última actualización</dt>
                <dd class="col-sm-9 mb-0">{{ $usuario->updated_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </dl>
        </div>
    </div>
@endsection
