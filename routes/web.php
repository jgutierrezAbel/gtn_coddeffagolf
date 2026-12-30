<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProyectoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->prefix('perfil')->name('perfil.')->group(function () {
    Route::get('/', [PerfilController::class, 'show'])->name('show');
    Route::get('/password', [PerfilController::class, 'editPassword'])->name('password.edit');
    Route::put('/password', [PerfilController::class, 'updatePassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::resource('proyectos', ProyectoController::class)
        ->names('proyectos')
        ->middleware('perfil:Administrador,Coordinador')
        ->only(['create', 'store', 'edit', 'update', 'destroy']);
    Route::resource('proyectos', ProyectoController::class)
        ->names('proyectos')
        ->only(['index', 'show']);
});

Route::middleware(['auth', 'perfil:Administrador'])->prefix('admin')->name('admin.')->group(function () {
    Route::patch('usuarios/{usuario}/toggle-estado', [UsuarioController::class, 'toggleEstado'])
        ->name('usuarios.toggle-estado');
    Route::resource('usuarios', UsuarioController::class);
});
