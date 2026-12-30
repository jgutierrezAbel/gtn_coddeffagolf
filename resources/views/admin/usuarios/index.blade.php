@extends('layouts.app')

@section('title', 'Usuarios | CODDEFFAGOLF')

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Gestión de Usuarios</h1>
            <p class="text-muted mb-0">Administra las cuentas y perfiles del sistema.</p>
        </div>
        <a href="{{ route('admin.usuarios.create') }}" class="btn btn-primary">Nuevo Usuario</a>
    </div>

    <div class="card page-card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.usuarios.index') }}" class="row g-3 align-items-end">
                <div class="col-12 col-md-4">
                    <label for="search" class="form-label">Buscar</label>
                    <input type="text" id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Nombre o correo">
                </div>
                <div class="col-12 col-md-3">
                    <label for="perfil_id" class="form-label">Perfil</label>
                    <select id="perfil_id" name="perfil_id" class="form-select">
                        <option value="">Todos</option>
                        @foreach ($perfiles as $perfil)
                            <option value="{{ $perfil->id }}" @selected(request('perfil_id') == $perfil->id)>{{ $perfil->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="">Todos</option>
                        <option value="activo" @selected(request('estado') === 'activo')>Activo</option>
                        <option value="inactivo" @selected(request('estado') === 'inactivo')>Inactivo</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                    <a href="{{ route('admin.usuarios.index') }}" class="btn btn-outline-secondary w-100">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card page-card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Perfil</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($usuarios as $usuario)
                            <tr>
                                <td class="fw-semibold">{{ $usuario->nombre }}</td>
                                <td>{{ $usuario->correo }}</td>
                                <td>{{ $usuario->perfil->nombre ?? 'Sin perfil' }}</td>
                                <td>
                                    @if ($usuario->estado === 'activo')
                                        <span class="badge text-bg-success">Activo</span>
                                    @else
                                        <span class="badge text-bg-secondary">Inactivo</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                        <a href="{{ route('admin.usuarios.show', $usuario) }}" class="btn btn-sm btn-outline-secondary">Ver</a>
                                        <a href="{{ route('admin.usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                        @if (auth()->id() !== $usuario->id)
                                            <form method="POST" action="{{ route('admin.usuarios.toggle-estado', $usuario) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm {{ $usuario->estado === 'activo' ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                                    {{ $usuario->estado === 'activo' ? 'Desactivar' : 'Activar' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge text-bg-light border align-self-center">Cuenta actual</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">No se encontraron usuarios.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $usuarios->links() }}
            </div>
        </div>
    </div>
@endsection
