<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CODDEFFAGOLF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand fw-bold">CODDEFFAGOLF</span>
            <form method="POST" action="{{ route('logout') }}" class="d-flex">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Cerrar Sesión</button>
            </form>
        </div>
    </nav>

    <main class="container py-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-md-5 text-center">
                <h1 class="h3 fw-bold mb-3">Bienvenido al Sistema CODDEFFAGOLF</h1>
                <p class="text-muted mb-1">Usuario autenticado:</p>
                <p class="fs-5 fw-semibold mb-1">{{ Auth::user()->nombre }}</p>
                <p class="mb-0">
                    <span class="badge text-bg-primary">
                        {{ Auth::user()->perfil->nombre ?? 'Sin perfil' }}
                    </span>
                </p>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
