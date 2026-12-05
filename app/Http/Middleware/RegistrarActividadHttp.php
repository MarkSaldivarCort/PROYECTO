<?php

namespace App\Http\Middleware;

use App\Models\ActividadHttp;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class RegistrarActividadHttp
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();

        // Solo registrar solicitudes de usuarios autenticados.
        if (!$usuario) {
            return $next($request);
        }

        $ruta = '/' . ltrim($request->path(), '/');

        // Limitar el registro a las rutas relacionadas con empleados.
        if (
            $ruta !== '/empleados' &&
            !str_starts_with($ruta, '/empleados/')
        ) {
            return $next($request);
        }

        // Capturar los datos antes de continuar la solicitud.
        $datos = [
            'usuario_id' => $usuario->id,
            'nombre_usuario' => $usuario->nombre_de_usuario
                ?? $usuario->email,
            'tipo_usuario' => $usuario->tipo_usuario,
            'ip' => $request->ip(),
            'metodo' => $request->method(),
            'ruta' => $ruta,
            'uri' => $request->getRequestUri(),
            'solicitada_en' => now(),
        ];

        $status = null;

        try {
            $response = $next($request);
            $status = $response->getStatusCode();

            return $response;
        } finally {
            // Registrar incluso cuando otro middleware rechaza
            // la solicitud, por ejemplo con HTTP 403.
            try {
                ActividadHttp::create(array_merge($datos, [
                    'http_status' => $status,
                ]));
            } catch (Throwable $e) {
                report($e);
            }
        }
    }
}
