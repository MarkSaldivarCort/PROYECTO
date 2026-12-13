<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuarios;

class Login extends Controller
{
    public function mostrar()
    {
        return view('login');
    }

    public function ingresar(Request $request)
    {
        $usuario = Usuarios::where(
            'nombre_de_usuario',
            $request->nombre_de_usuario
        )->first();

        if (!$usuario) {
            return back()
                ->with('error', 'Usuario no registrado')
                ->withInput();
        }

        if (
            !Hash::check(
                $request->password,
                $usuario->password
            )
        ) {
            return back()
                ->with('error', 'Contraseña incorrecta')
                ->withInput();
        }

        // Comprobar si la cuenta está bloqueada
        if ($usuario->bloqueado) {
            return back()
                ->with('error', 'Tu cuenta ha sido bloqueada. Contacta al administrador.')
                ->withInput($request->except('password'));
        }

        // Comprobar que el empleado asociado siga activo.
        if (!$usuario->empleado || $usuario->empleado->estatus !== 'activo') {
            return back()
                ->with('error', 'Tu cuenta no tiene un empleado activo asociado. Contacta al administrador.')
                ->withInput($request->except('password'));
        }

        Auth::login($usuario);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
