<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Usuarios;
use App\Models\Empleado;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistroUsuarios extends Controller
{
    public function mostrar()
    {
        return view('registro');
    }

    public function cargarBD(Request $request)
    {
        $request->merge([
            'correo_electronico' => strtolower(
                trim($request->correo_electronico ?? '')
            ),
            'nombre_de_usuario' => trim(
                $request->nombre_de_usuario ?? ''
            ),
        ]);

        $request->validate([
            'correo_electronico' => [
                'required',
                'email',
                'max:150',
            ],
            'nombre_de_usuario' => [
                'required',
                'max:15',
                'unique:usuarios,nombre_de_usuario',
            ],
            'password' => [
                'required',
                'min:8',
                'confirmed',
            ],
        ], [
            'correo_electronico.required' =>
                'Debes introducir tu correo empresarial.',
            'correo_electronico.email' =>
                'El formato del correo es inválido.',
            'nombre_de_usuario.required' =>
                'Debes introducir un nombre de usuario.',
            'nombre_de_usuario.unique' =>
                'Nombre de usuario no disponible.',
            'password.required' =>
                'Debes introducir una contraseña.',
            'password.min' =>
                'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' =>
                'Las contraseñas no coinciden.',
        ]);

        $usuario = DB::transaction(function () use ($request) {

            // Buscar un empleado activo por su correo.
            $empleado = Empleado::whereRaw(
                'LOWER(TRIM(email)) = ?',
                [$request->correo_electronico]
            )
                ->where('estatus', 'activo')
                ->lockForUpdate()
                ->first();

            if (!$empleado) {
                throw ValidationException::withMessages([
                    'correo_electronico' =>
                        'El correo no corresponde a un empleado activo de la organización.',
                ]);
            }

            // Comprobar que el empleado no tenga una cuenta.
            $yaTieneUsuario = Usuarios::where(
                'empleado_id',
                $empleado->id
            )->exists();

            if ($yaTieneUsuario) {
                throw ValidationException::withMessages([
                    'correo_electronico' =>
                        'Este empleado ya tiene una cuenta registrada en el sistema.',
                ]);
            }

            // Crear únicamente los datos de acceso.
            return Usuarios::create([
                'empleado_id' => $empleado->id,
                'nombre_de_usuario' => $request->nombre_de_usuario,
                'password' => $request->password,
                'tipo_usuario' => 'analista_rrhh',
                'bloqueado' => false,
            ]);
        });

        // Iniciar sesión y enviar la verificación al correo del empleado.
        Auth::login($usuario);

        $usuario->sendEmailVerificationNotification();

        return redirect()->route('verification.notice');
    }
}