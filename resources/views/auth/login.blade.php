@extends('layouts.guest')

@section('title', 'Iniciar sesión | CODDEFFAGOLF')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-11 col-sm-8 col-md-6 col-lg-4">
                <div class="card auth-card">
                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4">
                            <img src="{{ asset('photos/logo_code.png') }}" alt="Logo CODDEFFAGOLF" class="auth-logo mb-3">
                            <h1 class="h4 auth-title fw-bold mb-1">CODDEFFAGOLF</h1>
                            <p class="auth-subtitle mb-0">Sistema de Gestión de Proyectos</p>
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo electrónico</label>
                                <input
                                    type="email"
                                    class="form-control @error('correo') is-invalid @enderror"
                                    id="correo"
                                    name="correo"
                                    value="{{ old('correo') }}"
                                    required
                                    autofocus
                                >
                                @error('correo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <div class="password-field">
                                    <input
                                        type="password"
                                        class="form-control @error('password') is-invalid @enderror"
                                        id="password"
                                        name="password"
                                        required
                                    >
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
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label" for="remember">Recordarme</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                Iniciar sesión
                            </button>
                        </form>
                    </div>
                </div>

                <p class="text-center auth-footer mt-3 mb-0 small">
                    &copy; {{ date('Y') }} CODDEFFAGOLF
                </p>
            </div>
        </div>
    </div>
@endsection
