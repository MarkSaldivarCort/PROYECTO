<?php

namespace App\Http\Controllers;

use App\Models\AlertaSuricata;
use App\Models\AuditoriaExportacion;
use App\Models\ActividadHttp;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Usuarios;

class AlertaSuricataController extends Controller
{

    public function index()
    {
        // SIDs de las cinco reglas DLP implementadas
        $sidsPermitidos = [
            1000001,
            1000002,
            1000003,
            1000004,
            1000005,
        ];

        // Obtener el SID seleccionado
        $sidSeleccionado = request()->query('sid');

        // Construir la consulta de alertas
        $query = AlertaSuricata::query();

        // Aplicar el filtro únicamente si el SID es válido
        if (
            $sidSeleccionado !== null &&
            in_array((string) $sidSeleccionado, array_map('strval', $sidsPermitidos), true)
        ) {
            $sidSeleccionado = (int) $sidSeleccionado;
            $query->where('sid', $sidSeleccionado);
        } else {
            $sidSeleccionado = null;
        }

        // Obtener alertas paginadas y conservar el filtro
        $alertas = $query
            ->orderBy('fecha_evento', 'desc')
            ->paginate(20)
            ->withQueryString();

        // Identificar al responsable de cada alerta
        $alertas->getCollection()->transform(function ($alerta) {
            $this->identificarResponsable($alerta);

            return $alerta;
        });

        // Indicadores generales (sin aplicar el filtro)
        $exportaciones = AuditoriaExportacion::count();
        $totalAlertas = AlertaSuricata::count();
        $criticas = AlertaSuricata::where('severity', 1)->count();
        $altas = AlertaSuricata::where('severity', 2)->count();

        return view(
            'alertas_suricata',
            compact(
                'alertas',
                'totalAlertas',
                'criticas',
                'altas',
                'exportaciones',
                'sidSeleccionado'
            )
        );
    }


    public function show($id)
    {
        $alerta = AlertaSuricata::findOrFail($id);

        $this->identificarResponsable($alerta);

        return view('alertas.show', compact('alerta'));
    }

    /**
     * Identificar al usuario responsable mediante auditorías
     * y registros de actividad HTTP.
     */
    private function identificarResponsable($alerta): void
    {
        $sid = (int) $alerta->sid;

        // IP del cliente según la dirección del tráfico.
        $alerta->ip_responsable = $sid === 1000002
            ? $alerta->dest_ip
            : $alerta->src_ip;

        $alerta->usuario_responsable = 'No identificado';
        $alerta->rol_responsable = 'No identificado';

        if (!$alerta->fecha_evento) {
            return;
        }

        $fecha = Carbon::parse($alerta->fecha_evento);


        /*
         * SIDs de exportación:
         * 1000001: extracción masiva.
         * 1000002: exposición de RFC.
         */

        if (in_array($sid, [1000001, 1000002], true)) {

            $ip = $sid === 1000002
                ? $alerta->dest_ip
                : $alerta->src_ip;

            if (!$ip) {
                return;
            }

            $auditorias = AuditoriaExportacion::where('ip', $ip)
                ->whereNotNull('usuario_id')
                ->whereBetween('created_at', [
                    $fecha->copy()->subSeconds(60),
                    $fecha->copy()->addSeconds(60),
                ])
                ->orderByDesc('created_at')
                ->get();

            $candidatos = $auditorias
                ->unique('usuario_id')
                ->values();

            if ($candidatos->count() !== 1) {
                return;
            }

            $responsable = $candidatos->first();

            $usuario = \App\Models\Usuarios::find($responsable->usuario_id);

            $alerta->usuario_responsable =
                $usuario?->nombre_de_usuario ?: 'No identificado';

            $alerta->rol_responsable =
                $usuario?->tipo_usuario ?: 'No identificado';
            return;
        }

        /*
         * SIDs de actividad HTTP:
         * 1000003: consulta masiva.
         * 1000004: posible SQL Injection.
         * 1000005: exportación fuera de horario.
         */

        if (in_array($sid, [1000003, 1000004, 1000005], true)) {

            $ip = $alerta->src_ip;
            $metodo = strtoupper((string) $alerta->http_method);

            $url = (string) $alerta->http_url;
            $ruta = parse_url($url, PHP_URL_PATH);

            if (!$ip || !$metodo || !$ruta) {
                return;
            }

            $ruta = '/' . trim($ruta, '/');

            if ($ruta === '') {
                $ruta = '/';
            }

            // SID 1000005 puede necesitar una ventana mayor
            // porque se registra al finalizar la respuesta HTTP.
            $ventana = $sid === 1000005 ? 60 : 10;

            $actividades = ActividadHttp::where('ip', $ip)
                ->where('metodo', $metodo)
                ->where('ruta', $ruta)
                ->whereNotNull('usuario_id')
                ->whereBetween('solicitada_en', [
                    $fecha->copy()->subSeconds($ventana),
                    $fecha->copy()->addSeconds($ventana),
                ])
                ->orderByDesc('solicitada_en')
                ->get();

            $candidatos = $actividades
                ->unique('usuario_id')
                ->values();

            if ($candidatos->count() !== 1) {
                return;
            }

            $responsable = $candidatos->first();

            $usuario = \App\Models\Usuarios::find($responsable->usuario_id);

            $alerta->usuario_responsable =
                $usuario?->nombre_de_usuario ?: 'No identificado';

            $alerta->rol_responsable =
                $usuario?->tipo_usuario ?: 'No identificado';
        }

    }

    /**
     * Consultar alertas nuevas para las notificaciones
     * del administrador.
     */
    public function notificaciones(Request $request)
    {
        $datos = $request->validate([
            'despues' => ['required', 'integer', 'min:0'],
        ]);

        $ultimoIdConsultado = (int) $datos['despues'];

        $alertas = AlertaSuricata::where('id', '>', $ultimoIdConsultado)
            ->orderBy('id', 'asc')
            ->limit(20)
            ->get();

        $notificaciones = $alertas->map(function ($alerta) {
            return [
                'id' => $alerta->id,
                'signature' => $alerta->signature,
                'sid' => $alerta->sid,
                'severity' => $alerta->severity,
                'fecha_evento' => $alerta->fecha_evento
                    ? $alerta->fecha_evento->format('d/m/Y H:i:s')
                    : 'Fecha no disponible',
                'url' => route('alertas.show', $alerta->id),
            ];
        });

        return response()->json([
            'notificaciones' => $notificaciones,
            'ultimo_id' => $alertas->last()?->id ?? $ultimoIdConsultado,
        ]);
    }
}
