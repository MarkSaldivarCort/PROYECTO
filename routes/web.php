<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroUsuarios;
use App\Http\Controllers\Login;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuarios;
use App\Http\Controllers\AlertaSuricataController;
use App\Http\Controllers\EmpleadoController;
use App\Http\Controllers\DesvinculacionController;
use App\Http\Controllers\UsuarioController;


Route::get('/', function () {return view('bienvenida');})->name('bienvenida');

Route::middleware('guest')->group(function () {

    Route::get('/registro', [RegistroUsuarios::class, 'mostrar'])
        ->name('registro');

    Route::post('/registro', [RegistroUsuarios::class, 'cargarBD'])
        ->name('registro.procesar');

});


Route::get('/login', [Login::class, 'mostrar'])->name('login');

Route::post('/login', [Login::class, 'ingresar']);

Route::get('/email/verificar/{id}/{hash}', function ($id, $hash) {
    $usuario = Usuarios::findOrFail($id);
    if (
        !hash_equals(
            sha1($usuario->getEmailForVerification()),
            $hash
        )
    ) {
        abort(403);
    }
    // Ya estaba verificado
    if ($usuario->hasVerifiedEmail()) {
        return view('correo_ya_verificado');
    }
    // Primera verificación
    $usuario->markEmailAsVerified();
    return view('verificado');
})->middleware(['signed', 'throttle:6,1'])->name('verification.verify');

Route::get('/email/verificar', function () {
    return view('verifica_correo');
})->name('verification.notice');


Route::middleware(['auth', 'usuario.activo', 'verified', 'actividad.http', 'bloqueo.global'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [EmpleadoController::class, 'index'])
        ->name('dashboard');

    // Notificaciones de nuevas alertas: únicamente administrador
    Route::get('/alertas/notificaciones', [AlertaSuricataController::class, 'notificaciones'])
        ->middleware('admin')
        ->name('alertas.notificaciones');

    // Alertas DLP: admin y colaborador
    Route::get('/alertas', [AlertaSuricataController::class, 'index'])
        ->middleware('alertas.dlp')
        ->name('alertas');

    // Alta de empleados: administrador y analista de RR. HH.
    Route::get('/empleados/crear', [EmpleadoController::class, 'crear'])
        ->name('empleados.crear');

    Route::post('/empleados', [EmpleadoController::class, 'store'])
        ->name('empleados.store');

    Route::get('/alertas/{id}', [AlertaSuricataController::class, 'show'])
        ->middleware('alertas.dlp')
        ->name('alertas.show');

    // Consultar usuarios: administrador y colaborador
    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->middleware('usuarios.gestion')
        ->name('usuarios.index');

    // Cambiar roles: únicamente administrador
    Route::put('/usuarios/{usuario}/rol', [UsuarioController::class, 'actualizarRol'])
        ->middleware('admin')
        ->name('usuarios.actualizarRol');

    // Bloquear y desbloquear usuarios
    Route::patch('/usuarios/{usuario}/bloqueo', [UsuarioController::class, 'actualizarBloqueo'])
        ->middleware('usuarios.gestion')
        ->name('usuarios.actualizarBloqueo');

    // Empleados
    Route::get('/empleados/buscar', [EmpleadoController::class, 'buscar'])
        ->name('empleados.buscar');

    Route::get('/empleados/sugerencias', [EmpleadoController::class, 'sugerencias'])
        ->name('empleados.sugerencias');

    Route::get('/empleados/{id}', [EmpleadoController::class, 'show'])
        ->whereNumber('id')
        ->name('empleados.show');

    Route::get('/empleados/exportar', [EmpleadoController::class, 'exportar'])
        ->middleware('horario.exportacion')
        ->name('empleados.exportar');

    // Desvinculaciones
    Route::get('/desvinculaciones', [DesvinculacionController::class, 'index'])
        ->name('desvinculaciones.index');

    Route::post('/desvinculaciones', [DesvinculacionController::class, 'store'])
        ->name('desvinculaciones.store');

    Route::get('/desvinculaciones/buscar-empleados', [DesvinculacionController::class, 'buscarEmpleados'])
        ->name('desvinculaciones.buscarEmpleados');

    Route::get('/empleados', function () {
        return response('Not Found', 404); })
        ->name('empleados.no-encontrado');
});

// Cierre de sesión: requiere autenticación, pero no verificación del correo
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('bienvenida');
})->middleware('auth')->name('logout');
