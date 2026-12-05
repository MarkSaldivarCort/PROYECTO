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
        // Normalizar los datos recibidos.
        $request->merge([
            'correo_electronico' => strtolower(
                trim($request->correo_electronico ?? '')
            ),
            'nombre_de_usuario' => trim(
                $request->nombre_de_usuario ?? ''
            ),
        ]);

        // Validar los campos que introduce el usuario.
        $request->validate([
            'correo_electronico' => [
                'required',
                'email',
                'max:150',
                'unique:usuarios,email',
            ],
            'telefono' => [
                'required',
                'numeric',
                'digits_between:10,12',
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
            'correo_electronico.unique' =>
                'Este correo ya está asociado a una cuenta.',
            'telefono.digits_between' =>
                'Debes introducir un número de teléfono válido.',
            'telefono.numeric' =>
                'El teléfono debe ser numérico.',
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

            // Buscar al empleado por su correo empresarial.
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

            // Comprobar que el empleado no tenga una cuenta vinculada.
            $yaTieneUsuario = Usuarios::where(
                'empleado_id',
                $empleado->id
            )->exists();

            // Comprobar también cuentas históricas asociadas al mismo correo.
            $correoRegistrado = Usuarios::whereRaw(
                'LOWER(TRIM(email)) = ?',
                [$request->correo_electronico]
            )->exists();

            if ($yaTieneUsuario || $correoRegistrado) {
                throw ValidationException::withMessages([
                    'correo_electronico' =>
                        'Este empleado ya tiene una cuenta registrada en el sistema.',
                ]);
            }

            // Crear la cuenta vinculada al empleado.
            return Usuarios::create([
                'empleado_id' => $empleado->id,
                'nombres' => $empleado->nombres,
                'apellidos' => $empleado->apellidos,
                'email' => strtolower(trim($empleado->email)),
                'telefono' => $request->telefono,
                'nombre_de_usuario' => $request->nombre_de_usuario,
                'password' => $request->password,
                'tipo_usuario' => 'analista_rrhh',
            ]);
        });

        // Iniciar sesión y solicitar verificación del correo.
        Auth::login($usuario);

        $usuario->sendEmailVerificationNotification();

        return redirect()->route('verification.notice');
    }
}
