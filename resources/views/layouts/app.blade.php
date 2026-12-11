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

            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-white d-none d-sm-inline">{{ Auth::user()->nombre }}</span>
                @endauth
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Cerrar Sesión</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4 py-md-5">
        @yield('content')
    </main>
</body>
</html>
