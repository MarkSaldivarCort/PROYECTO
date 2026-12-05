<?php

namespace App\Http\Middleware;

use App\Models\BloqueoExportacion;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BloqueoGlobal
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

        // 1. Restringir el acceso global únicamente a analistas.
        if (
            $usuario->tipo_usuario === 'analista_rrhh'
            && !$dentroHorario
        ) {
            return response()->view(
                'acceso_fuera_horario',
                [],
                403
            );
        }

        // 2. Conservar el bloqueo por exceso de exportaciones.
        $bloqueo = BloqueoExportacion::where('usuario_id', $usuario->id)
            ->where('bloqueado_hasta', '>', $ahora)
            ->latest('bloqueado_hasta')
            ->first();

        if ($bloqueo) {
            $minutosRestantes = max(
                1,
                (int) ceil(
                    $ahora->diffInSeconds($bloqueo->bloqueado_hasta) / 60
                )
            );

            return response()->view(
                'empleados.exportacion_bloqueada',
                compact('minutosRestantes'),
                429
            );
        }

        return $next($request);
    }
}
