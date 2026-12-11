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
                                <input
                                    type="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    id="password"
                                    name="password"
                                    required
                                >
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
