@extends('layouts.app')

@section('title', 'Editar Proyecto | CODDEFFAGOLF')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Editar Proyecto</h1>
        <p class="text-muted mb-0">Código: <span class="fw-semibold">{{ $proyecto->codigo_formateado }}</span></p>
    </div>

    <div class="card page-card">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('proyectos.update', $proyecto) }}" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-12">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control @error('nombre') is-invalid @enderror" value="{{ old('nombre', $proyecto->nombre) }}" required>
                        @error('nombre')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea id="descripcion" name="descripcion" class="form-control @error('descripcion') is-invalid @enderror" rows="3">{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                        @error('descripcion')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="objetivo_general" class="form-label">Objetivo general</label>
                        <textarea id="objetivo_general" name="objetivo_general" class="form-control @error('objetivo_general') is-invalid @enderror" rows="3">{{ old('objetivo_general', $proyecto->objetivo_general) }}</textarea>
                        @error('objetivo_general')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="fecha_inicio" class="form-label">Fecha de inicio</label>
                        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" value="{{ old('fecha_inicio', $proyecto->fecha_inicio?->format('Y-m-d')) }}">
                        @error('fecha_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="fecha_final" class="form-label">Fecha final</label>
                        <input type="date" id="fecha_final" name="fecha_final" class="form-control @error('fecha_final') is-invalid @enderror" value="{{ old('fecha_final', $proyecto->fecha_final?->format('Y-m-d')) }}">
                        @error('fecha_final')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="estado" class="form-label">Estado</label>
                        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror" required>
                            @foreach ($estados as $estado)
                                <option value="{{ $estado }}" @selected(old('estado', $proyecto->estado) === $estado)>{{ ucfirst($estado) }}</option>
                            @endforeach
                        </select>
                        @error('estado')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="presupuesto_total" class="form-label">Presupuesto total</label>
                        <input type="number" step="0.01" min="0" id="presupuesto_total" name="presupuesto_total" class="form-control @error('presupuesto_total') is-invalid @enderror" value="{{ old('presupuesto_total', $proyecto->presupuesto_total) }}">
                        @error('presupuesto_total')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                @include('proyectos._colaboradores')

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('proyectos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
