@extends('layouts.app')

@section('title', 'Dashboard | CODDEFFAGOLF')

@section('content')
    <div class="card welcome-card mb-4">
        <div class="card-body p-4 p-md-5">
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

    <div class="card welcome-card">
        <div class="card-body p-4">
            <h2 class="h6 text-uppercase text-muted fw-bold mb-3">Colores base del sistema</h2>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="swatch swatch-primary">Primary</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="swatch swatch-secondary">Secondary</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="swatch swatch-accent">Accent</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="swatch swatch-bg">Background</div>
                </div>
            </div>
        </div>
    </div>
@endsection
