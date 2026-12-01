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


Route::get('/', function () {
    return view('/login');
});

Route::get('/registro',[RegistroUsuarios::class, 'mostrar']);

Route::post('/registro', [RegistroUsuarios::class, 'cargarBD']);


Route::get('/login',[Login::class, 'mostrar'])->name('login');

Route::post('/login',[Login::class, 'ingresar']);

Route::get('/email/verificar/{id}/{hash}', function ($id, $hash) {
    $usuario = Usuarios::findOrFail($id);
    if (! hash_equals(
        sha1($usuario->getEmailForVerification()),
        $hash
    )) {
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


Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [EmpleadoController::class, 'index'])
        ->name('dashboard');

    // Alertas DLP: admin y colaborador
    Route::get('/alertas', [AlertaSuricataController::class, 'index'])
        ->middleware('alertas.dlp')
        ->name('alertas');

    Route::get('/alertas/{id}', [AlertaSuricataController::class, 'show'])
        ->middleware('alertas.dlp')
        ->name('alertas.show');

    // Administración: únicamente admin
    Route::get('/usuarios', [UsuarioController::class, 'index'])
        ->middleware('admin')
        ->name('usuarios.index');

    Route::put('/usuarios/{usuario}/rol', [UsuarioController::class, 'actualizarRol'])
        ->middleware('admin')
        ->name('usuarios.actualizarRol');

    // Empleados
    Route::get('/empleados/buscar', [EmpleadoController::class, 'buscar'])
        ->name('empleados.buscar');

    Route::get('/empleados/sugerencias', [EmpleadoController::class, 'sugerencias'])
        ->name('empleados.sugerencias');

    Route::get('/empleados/{id}', [EmpleadoController::class, 'show'])
        ->whereNumber('id')
        ->name('empleados.show');

    Route::get('/empleados/exportar', [EmpleadoController::class, 'exportar'])
        ->name('empleados.exportar');

    // Desvinculaciones
    Route::get('/desvinculaciones', [DesvinculacionController::class, 'index'])
        ->name('desvinculaciones.index');

    Route::post('/desvinculaciones', [DesvinculacionController::class, 'store'])
        ->name('desvinculaciones.store');

    Route::get('/desvinculaciones/buscar-empleados', [DesvinculacionController::class, 'buscarEmpleados'])
        ->name('desvinculaciones.buscarEmpleados');
});

// Cierre de sesión: requiere autenticación, pero no verificación del correo
Route::post('/logout', function () {
    Auth::logout();

    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/login');
})->middleware('auth')->name('logout');
