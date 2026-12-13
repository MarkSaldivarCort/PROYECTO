<?php

namespace App\Http\Controllers;

use App\Models\Usuarios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuarios::with('empleado')
            ->orderBy('id', 'asc')
            ->paginate(20);
        return view('usuarios.index', compact('usuarios'));
    }

    public function actualizarRol(Request $request, Usuarios $usuario)
    {
        $datos = $request->validate([
            'tipo_usuario' => 'required|in:admin,colaborador,analista_rrhh',
            'password' => 'required|string',
        ]);

        // Verificar la contraseña del administrador autenticado
        if (!Hash::check($datos['password'], auth()->user()->password)) {
            return back()
                ->withErrors([
                    'password' => 'La contraseña ingresada es incorrecta.'
                ])
                ->withInput($request->except('password'));
        }

        // Evitar que el sistema se quede sin administradores
        $actualizado = DB::transaction(function () use ($usuario, $datos) {

            $usuarios = Usuarios::orderBy('id')
                ->lockForUpdate()
                ->get();

            $objetivo = $usuarios->firstWhere('id', $usuario->id);

            $totalAdministradores = $usuarios
                ->where('tipo_usuario', 'admin')
                ->count();

            if (
                $objetivo->tipo_usuario === 'admin' &&
                $datos['tipo_usuario'] !== 'admin' &&
                $totalAdministradores <= 1
            ) {
                return false;
            }

            $objetivo->update([
                'tipo_usuario' => $datos['tipo_usuario']
            ]);

            return true;
        });

        if (!$actualizado) {
            return back()->with(
                'error',
                'No puedes quitar el rol al último administrador del sistema.'
            );
        }

        return redirect()
            ->route('usuarios.index')
            ->with('success', 'El rol del usuario se actualizó correctamente.');
    }



    public function actualizarBloqueo(Request $request, Usuarios $usuario)
    {
        $datos = $request->validate([
            'bloqueado' => 'required|boolean',
            'password' => 'required|string',
        ]);

        $actor = auth()->user();

        // Verificar que no intente bloquearse a sí mismo.
        if ($usuario->id === $actor->id) {
            return back()->with('error', 'No puedes bloquear tu propia cuenta.');
        }

        // Verificar los permisos según el rol.
        $rolesPermitidos = match ($actor->tipo_usuario) {
            'admin' => ['colaborador', 'analista_rrhh'],
            'colaborador' => ['analista_rrhh'],
            default => [],
        };

        if (!in_array($usuario->tipo_usuario, $rolesPermitidos)) {
            abort(403, 'No tienes permisos para modificar el acceso de este usuario.');
        }

        // Confirmar la contraseña del usuario que realiza la operación.
        if (!Hash::check($datos['password'], $actor->password)) {
            return back()
                ->with('error', 'La contraseña ingresada es incorrecta.')
                ->withInput($request->except('password'));
        }

        // Actualizar el estado de la cuenta.
        $usuario->bloqueado = (bool) $datos['bloqueado'];
        $usuario->save();

        return redirect()
            ->route('usuarios.index')
            ->with('success', $usuario->bloqueado
                ? 'El usuario fue bloqueado correctamente.'
                : 'El usuario fue desbloqueado correctamente.');
    }
}
