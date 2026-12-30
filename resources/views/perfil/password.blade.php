@extends('layouts.app')

@section('title', 'Cambiar Contraseña | CODDEFFAGOLF')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Cambiar Contraseña</h1>
        <p class="text-muted mb-0">Actualiza la contraseña de tu cuenta.</p>
    </div>

    <div class="card page-card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('perfil.password.update') }}" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="current_password" class="form-label">Contraseña actual</label>
                        <div class="password-field">
                            <input type="password" id="current_password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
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
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label">Nueva contraseña</label>
                        <div class="password-field">
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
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
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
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
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
