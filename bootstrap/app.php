<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use App\Http\Middleware\RegistrarActividadHttp;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\SoloAdministrador::class,
            'alertas.dlp' => \App\Http\Middleware\AccesoAlertasDlp::class,
            'usuarios.gestion' => \App\Http\Middleware\GestionUsuarios::class,
            'usuario.activo' => \App\Http\Middleware\UsuarioActivo::class,
            'bloqueo.global' => \App\Http\Middleware\BloqueoGlobal::class,
            'actividad.http' => RegistrarActividadHttp::class,
            'horario.exportacion' => \App\Http\Middleware\HorarioExportacion::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (
            InvalidSignatureException $e,
            $request
        ) {
            return response()->view(
                'correo_ya_verificado',
                [],
                403
            );
        });
    })->create();

