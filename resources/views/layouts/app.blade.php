<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CODDEFFAGOLF')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg app-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('dashboard') }}">
                <img src="{{ asset('photos/logo_code.png') }}" alt="Logo CODDEFFAGOLF">
                <span class="app-brand-text">CODDEFFAGOLF</span>
            </a>

            @auth
                <div class="dropdown">
                    <button class="btn app-user-toggle d-flex align-items-center gap-2" type="button" id="userMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg class="app-menu-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" aria-hidden="true">
                            <path d="M2 4h12M2 8h12M2 12h12"/>
                        </svg>
                        <span class="d-none d-sm-inline">{{ Auth::user()->nombre }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end app-user-dropdown" aria-labelledby="userMenuButton">
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('perfil.show') }}">
                                <svg class="app-menu-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="8" cy="5" r="2.5"/>
                                    <path d="M3 13.5a5 5 0 0 1 10 0"/>
                                </svg>
                                Ver mi Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('perfil.password.edit') }}">
                                <svg class="app-menu-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3.5" y="7" width="9" height="6.5" rx="1"/>
                                    <path d="M5.5 7V5a2.5 2.5 0 0 1 5 0v2"/>
                                </svg>
                                Cambiar Contraseña
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2">
                                    <svg class="app-menu-icon" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M6 3H3.5a1 1 0 0 0-1 1v8a1 1 0 0 0 1 1H6"/>
                                        <path d="M10.5 11 13.5 8l-3-3"/>
                                        <path d="M13.5 8H6.5"/>
                                    </svg>
                                    Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @auth
            <div class="mb-4">
                <div class="nav app-subnav gap-2">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('proyectos.*') ? 'active' : '' }}" href="{{ route('proyectos.index') }}">Proyectos</a>
                    @if ((Auth::user()->perfil->nombre ?? null) === 'Administrador')
                        <a class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}" href="{{ route('admin.usuarios.index') }}">Usuarios</a>
                    @endif
                </div>
            </div>
        @endauth

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>

