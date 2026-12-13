<?php

namespace App\Http\Controllers;
use App\Models\Empleado;
use Illuminate\Http\Request;
use App\Models\AuditoriaExportacion;
use App\Models\BloqueoExportacion;

class EmpleadoController extends Controller
{
    public function index(Request $request)
    {
        $query = Empleado::where('estatus', 'activo');

        if ($request->filled('q')) {

            $buscar = $request->q;

            $query->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('departamento', 'like', "%{$buscar}%");
        }

        $empleados = $query->paginate(15);

        return view(
            'dashboard',
            compact('empleados')
        );
    }

    public function crear()
    {
        abort_unless(
            in_array(auth()->user()->tipo_usuario, ['admin', 'analista_rrhh'], true),
            403
        );

        return view('empleados.crear');
    }

    public function store(Request $request)
    {
        abort_unless(
            in_array(auth()->user()->tipo_usuario, ['admin', 'analista_rrhh'], true),
            403
        );

        $datos = $request->validate([
            'nombres' => 'required|string|max:100',
            'apellidos' => 'required|string|max:120',
            'rfc' => [
                'required',
                'string',
                'min:12',
                'max:13',
                'regex:/^[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}$/',
                'unique:empleados,rfc',
            ],
            'curp' => [
                'required',
                'string',
                'size:18',
                'regex:/^[A-Z0-9]{18}$/',
                'unique:empleados,curp',
            ],
            'nss' => [
                'required',
                'digits:11',
                'unique:empleados,nss',
            ],
            'puesto' => 'required|string|max:100',
            'departamento' => 'required|string|max:100',
            'salario' => 'required|numeric|min:0|max:9999999999.99',
            'email' => 'required|email|max:150|unique:empleados,email',
            'telefono' => 'nullable|string|max:20',
            'estatus' => 'required|in:activo,inactivo',
            'fecha_ingreso' => 'required|date',
            'fecha_baja' => 'nullable|date|after_or_equal:fecha_ingreso',
        ], [
            'rfc.unique' => 'Este RFC ya está registrado.',
            'rfc.regex' => 'El formato del RFC no es válido.',
            'curp.unique' => 'Esta CURP ya está registrada.',
            'curp.size' => 'La CURP debe contener exactamente 18 caracteres.',
            'curp.regex' => 'La CURP solo debe contener letras y números.',
            'nss.unique' => 'Este NSS ya está registrado.',
            'nss.digits' => 'El NSS debe contener exactamente 11 dígitos.',
            'email.unique' => 'Este correo electrónico ya está registrado en otro empleado.',
            'email.required' => 'El correo electrónico empresarial es obligatorio.',
            'fecha_baja.after_or_equal' => 'La fecha de baja no puede ser anterior a la fecha de ingreso.',
        ]);

        // Normalizar los identificadores y el correo.
        $datos['rfc'] = mb_strtoupper(trim($datos['rfc']), 'UTF-8');
        $datos['curp'] = mb_strtoupper(trim($datos['curp']), 'UTF-8');
        $datos['email'] = mb_strtolower(trim($datos['email']));

        Empleado::create($datos);

        return redirect()
            ->route('dashboard')
            ->with('success', 'El empleado se registró correctamente.');
    }


    public function exportar()
    {
        $usuario = auth()->user();
        // Bloquear exportaciones fuera del horario laboral
        $ahora = now('America/Mexico_City');

        $dentroHorario = $ahora->isWeekday()
            && $ahora->format('H:i') >= '08:00'
            && $ahora->format('H:i') < '19:00';
        // Excepción para administradores
        $esAdministrador = $usuario->tipo_usuario === 'admin';
        if (!$dentroHorario && !$esAdministrador) {
            return response()->view(
                'empleados.exportacion_fuera_horario',
                [],
                403
            );
        }

        // if (!$dentroHorario) {
        //     return response()->view(
        //         'empleados.exportacion_fuera_horario',
        //         [],
        //         403
        //     );
        //}

        // Comprobar si el usuario tiene un bloqueo de exportación vigente
        $bloqueo = BloqueoExportacion::where('usuario_id', $usuario->id)
            ->where('bloqueado_hasta', '>', now())
            ->latest('bloqueado_hasta')
            ->first();

        if ($bloqueo) {
            $minutosRestantes = max(
                1,
                (int) ceil(now()->diffInSeconds($bloqueo->bloqueado_hasta) / 60)
            );

            return response()->view(
                'empleados.exportacion_bloqueada',
                compact('minutosRestantes'),
                429
            );
        }

        // Contar las exportaciones del usuario durante los últimos 10 minutos
        $exportacionesRecientes = AuditoriaExportacion::where('usuario_id', $usuario->id)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->count();

        // Si ya realizó 3 exportaciones, generar un bloqueo preventivo
        if ($exportacionesRecientes >= 3) {

            BloqueoExportacion::create([
                'usuario_id' => $usuario->id,
                'ip' => request()->ip(),
                'motivo' => 'Bloqueo preventivo por realizar 3 exportaciones en menos de 10 minutos',
                'bloqueado_hasta' => now()->addMinutes(10),
            ]);

            return response()->view(
                'empleados.exportacion_bloqueada',
                ['minutosRestantes' => 10],
                429
            );
        }

        // Registrar quién realizó la exportación
        AuditoriaExportacion::create([
            'usuario_id' => $usuario->id,
            'nombre_usuario' => $usuario->empleado->nombres . ' ' . $usuario->empleado->apellidos,
            'tipo_usuario' => $usuario->tipo_usuario,
            'ip' => request()->ip(),
            'created_at' => now(),
        ]);



        $empleados = Empleado::all();

        $archivo = 'empleados.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $archivo . '"',
        ];

        $callback = function () use ($empleados) {
            $file = fopen('php://output', 'w');

            // UTF-8 para conservar acentos y caracteres especiales
            fwrite($file, "\xEF\xBB\xBF");

            // Encabezados
            fputcsv($file, [
                'id',
                'nombre completo',
                'rfc',
                'curp',
                'nss',
                'puesto',
                'departamento',
                'salario',
                'correo',
                'telefono',
                'estatus',
                'fecha de ingreso',
                'fecha de baja'
            ]);

            foreach ($empleados as $e) {

                // Construir el nombre completo
                $nombreCompleto = trim(
                    ($e->nombres ?? '') . ' ' . ($e->apellidos ?? '')
                );

                // Formatear fechas
                $fechaIngreso = $e->fecha_ingreso
                    ? \Illuminate\Support\Carbon::parse($e->fecha_ingreso)->format('d/m/Y')
                    : '';

                $fechaBaja = $e->fecha_baja
                    ? \Illuminate\Support\Carbon::parse($e->fecha_baja)->format('d/m/Y')
                    : '';

                fputcsv($file, [
                    $e->id,
                    $nombreCompleto,
                    $e->rfc,
                    $e->curp,
                    '="' . $e->nss . '"',
                    $e->puesto,
                    $e->departamento,
                    $e->salario,
                    $e->email,
                    $e->telefono,
                    $e->estatus,
                    $fechaIngreso,
                    $fechaBaja
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);

    }


    public function buscar(Request $request)
    {
        $busqueda = trim($request->input('busqueda', ''));

        $empleados = Empleado::where('estatus', 'activo')
            ->where(function ($query) use ($busqueda) {
                $query->where('nombres', 'like', "%{$busqueda}%")
                    ->orWhere('apellidos', 'like', "%{$busqueda}%")
                    ->orWhere('departamento', 'like', "%{$busqueda}%")
                    ->orWhereRaw(
                        "CONCAT(nombres, ' ', apellidos) LIKE ?",
                        ["%{$busqueda}%"]
                    );
            })
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('dashboard', compact('empleados'));
    }


    public function sugerencias(Request $request)
    {
        $busqueda = trim($request->input('busqueda', ''));

        if (strlen($busqueda) < 2) {
            return response()->json([]);
        }

        $empleados = Empleado::where('estatus', 'activo')
            ->where(function ($query) use ($busqueda) {
                $query->where('nombres', 'like', "%{$busqueda}%")
                    ->orWhere('apellidos', 'like', "%{$busqueda}%")
                    ->orWhere('departamento', 'like', "%{$busqueda}%");
            })
            ->orderBy('nombres')
            ->limit(8)
            ->get(['id', 'nombres', 'apellidos', 'departamento']);

        return response()->json($empleados);
    }

    public function show($id)
    {
        $empleado = Empleado::findOrFail($id);

        return view(
            'empleados.show',
            compact('empleado')
        );
    }
}