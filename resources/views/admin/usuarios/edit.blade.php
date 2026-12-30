@extends('layouts.app')

@section('title', 'Editar Usuario | CODDEFFAGOLF')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Editar Usuario</h1>
        <p class="text-muted mb-0">Actualiza la información de la cuenta.</p>
    </div>

    <div class="card page-card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.usuarios.update', $usuario) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $usuario->nombre) }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email" id="correo" name="correo" class="form-control @error('correo') is-invalid @enderror" value="{{ old('correo', $usuario->correo) }}" required>
                        @error('correo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="perfil_id" class="form-label">Perfil</label>
                        <select id="perfil_id" name="perfil_id" class="form-select @error('perfil_id') is-invalid @enderror" required>
                            @foreach ($perfiles as $perfil)
                                <option value="{{ $perfil->id }}" @selected(old('perfil_id', $usuario->perfil_id) == $perfil->id)>{{ $perfil->nombre }}</option>
                            @endforeach
                        </select>
                        @error('perfil_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="estado" class="form-label">Estado</label>
                        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
                            <option value="activo" @selected(old('estado', $usuario->estado) === 'activo')>Activo</option>
                            <option value="inactivo" @selected(old('estado', $usuario->estado) === 'inactivo')>Inactivo</option>
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <p class="small text-muted mb-0">Deja la contraseña en blanco para mantener la actual.</p>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label">Nueva contraseña (opcional)</label>
                        <div class="password-field">
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror">
                            <button type="button" class="btn password-toggle" data-toggle-password title="Mostrar contraseña" aria-label="Mostrar contraseña">
                                <svg class="icon-eye-open" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 8s3-5 7-5 7 5 7 5-3 5-7 5-7-5-7-5z"/>
                                    <circle cx="8" cy="8" r="2"/>
                                </svg>
                                <svg class="icon-eye-slash" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 1l14 14"/>
                                    <path d="M6.2 3.2A7.7 7.7 0 0 1 8 3c4 0 7 5 7 5a12.8 12.8 0 0 1-2.2 2.7"/>
                                    <path d="M4.2 4.6A12.9 12.9 0 0 0 1 8s3 5 7 5a7.5 7.5 0 0 0 2.3-.4"/>
                                    <path d="M6.6 6.6a2 2 0 0 0 2.8 2.8"/>
                                </svg>
                            </button>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password_confirmation" class="form-label">Confirmar nueva contraseña</label>
                        <div class="password-field">
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                            <button type="button" class="btn password-toggle" data-toggle-password title="Mostrar contraseña" aria-label="Mostrar contraseña">
                                <svg class="icon-eye-open" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 8s3-5 7-5 7 5 7 5-3 5-7 5-7-5-7-5z"/>
                                    <circle cx="8" cy="8" r="2"/>
                                </svg>
                                <svg class="icon-eye-slash" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M1 1l14 14"/>
                                    <path d="M6.2 3.2A7.7 7.7 0 0 1 8 3c4 0 7 5 7 5a12.8 12.8 0 0 1-2.2 2.7"/>
                                    <path d="M4.2 4.6A12.9 12.9 0 0 0 1 8s3 5 7 5a7.5 7.5 0 0 0 2.3-.4"/>
                                    <path d="M6.6 6.6a2 2 0 0 0 2.8 2.8"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
