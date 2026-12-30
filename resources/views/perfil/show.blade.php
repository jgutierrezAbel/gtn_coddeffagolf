@extends('layouts.app')

@section('title', 'Mi Perfil | CODDEFFAGOLF')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Mi Perfil</h1>
        <p class="text-muted mb-0">Información de tu cuenta en el sistema.</p>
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

                <dt class="col-sm-3">Fecha de registro</dt>
                <dd class="col-sm-9 mb-0">{{ $usuario->created_at?->format('d/m/Y H:i') ?? '—' }}</dd>
            </dl>
        </div>
    </div>
@endsection
