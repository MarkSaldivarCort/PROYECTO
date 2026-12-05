<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HorarioExportacion
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = auth()->user();

        if (!$usuario) {
            return $next($request);
        }

        $ahora = now('America/Mexico_City');

        $dentroHorario = $ahora->isWeekday()
            && $ahora->format('H:i') >= '08:00'
            && $ahora->format('H:i') < '19:00';

        // El colaborador no puede exportar fuera del horario laboral.
        if (
            $usuario->tipo_usuario === 'colaborador'
            && !$dentroHorario
        ) {
            return response()->view(
                'empleados.exportacion_fuera_horario',
                [],
                403
            );
        }

        return $next($request);
    }
}
