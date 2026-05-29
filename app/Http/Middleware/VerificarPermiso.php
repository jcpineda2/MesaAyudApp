<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerificarPermiso
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $modulo, string $accion): Response
    {
        $usuario = $request->user();

        if (! $usuario) {
            abort(401, 'No autenticado.');
        }

        if (! method_exists($usuario, 'tienePermiso')) {
            abort(500, 'El modelo de usuario no tiene el método tienePermiso().');
        }

        if (! $usuario->tienePermiso($modulo, $accion)) {
            abort(403, 'No tiene permiso para realizar esta acción.');
        }

        return $next($request);
    }
}
