<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPerfil
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$perfiles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $perfilNombre = Auth::user()->perfil->nombre ?? null;

        if (! $perfilNombre || ! in_array($perfilNombre, $perfiles, true)) {
            abort(403, 'No autorizado.');
        }

        return $next($request);
    }
}

