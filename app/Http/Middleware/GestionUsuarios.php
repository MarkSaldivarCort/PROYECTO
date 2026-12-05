<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GestionUsuarios
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!in_array(auth()->user()->tipo_usuario, ['admin', 'colaborador'])) {
            abort(403, 'No tienes permisos para gestionar usuarios.');
        }

        return $next($request);
    }
}
