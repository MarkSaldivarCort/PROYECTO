<?php

namespace App\Console\Commands;

use App\Models\AlertaSuricata;
use App\Models\AuditoriaExportacion;
use App\Models\BloqueoExportacion;
use App\Models\SuricataImportState;
use App\Models\ActividadHttp;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Throwable;

class LeerSuricata extends Command
{
    protected $signature = 'suricata:leer';

    protected $description = 'Lee eventos de Suricata directamente desde eve.json';

    public function handle(): int
    {
        // Evitar ejecuciones simultáneas del importador.
        $rutaBloqueo = storage_path('framework/suricata-import.lock');

        $archivoBloqueo = @fopen($rutaBloqueo, 'c');

        if ($archivoBloqueo === false) {
            $this->error(
                'No se pudo abrir el archivo de bloqueo de Suricata.'
            );

            return self::FAILURE;
        }

        // Solicitar bloqueo exclusivo sin esperar.
        if (!flock($archivoBloqueo, LOCK_EX | LOCK_NB)) {
            fclose($archivoBloqueo);

            $this->warn(
                'Ya existe una importación de Suricata en ejecución.'
            );

            return self::SUCCESS;
        }

        try {
            return $this->procesarEventos();
        } finally {
            // Liberar el bloqueo al terminar, incluso si ocurre un error.
            flock($archivoBloqueo, LOCK_UN);
            fclose($archivoBloqueo);
        }
    }

    protected function procesarEventos(): int
    {
        // Archivos en orden: primero el rotado y después el actual.
        $rutas = [
            '/var/log/suricata/eve.json.1',
            '/var/log/suricata/eve.json',
        ];

        $sidsPermitidos = [
            1000001,
            1000002,
            1000003,
            1000004,
            1000005,
        ];

        $firmasPermitidas = [
            'RRHH-DLP Posible extraccion masiva de empleados',
            'RRHH-DLP Exportacion de multiples RFC sin enmascarar',
            'RRHH-DLP Consulta masiva de fichas de empleados',
            'RRHH-DLP Posible SQL Injection',
            'RRHH-DLP Exportacion de empleados fuera del horario laboral',
        ];

        $eventosLeidos = 0;
        $alertasGuardadas = 0;
        $descartadasPorSid = 0;
        $descartadasPorFirma = 0;
        $descartadasPorHorario = 0;
        $duplicadas = 0;
        $jsonInvalidos = 0;
        $huboErrores = false;

        foreach ($rutas as $rutaArchivo) {

            $this->info("Procesando: {$rutaArchivo}");

            $handle = null;

            try {

                // Abrir el archivo local en modo lectura binaria.
                $handle = @fopen($rutaArchivo, 'rb');

                if ($handle === false) {
                    $handle = null;
                    $this->warn("Archivo no disponible: {$rutaArchivo}");
                    continue;
                }

                // Obtener inode y tamaño del archivo abierto.
                $datosArchivo = fstat($handle);

                clearstatcache(true, $rutaArchivo);
                $datosRuta = @stat($rutaArchivo);

                if ($datosArchivo === false || $datosRuta === false) {
                    throw new \RuntimeException(
                        'No se pudieron obtener los metadatos iniciales.'
                    );
                }

                $inodeActual = (string) $datosArchivo['ino'];
                $tamanoActual = (int) $datosArchivo['size'];

                // Verificar que la ruta siga apuntando al mismo archivo.
                if ((string) $datosRuta['ino'] !== $inodeActual) {
                    throw new \RuntimeException(
                        'El archivo cambió durante su apertura.'
                    );
                }

                // Recuperar estado independiente de cada archivo.
                $estado = SuricataImportState::firstOrCreate(
                    ['file_path' => $rutaArchivo],
                    [
                        'file_inode' => null,
                        'file_offset' => 0,
                    ]
                );

                $offsetInicial = (int) $estado->file_offset;

                // Detectar reemplazo del archivo.
                if (
                    $estado->file_inode !== null &&
                    (string) $estado->file_inode !== $inodeActual
                ) {
                    $this->warn(
                        'Se detectó un cambio de inode. Reiniciando offset.'
                    );

                    $offsetInicial = 0;
                }

                // Detectar truncamiento observable.
                if ($tamanoActual < $offsetInicial) {
                    $this->warn(
                        'Se detectó truncamiento. Reiniciando offset.'
                    );

                    $offsetInicial = 0;
                }

                // Posicionarse en el último byte procesado.
                if (fseek($handle, $offsetInicial) !== 0) {
                    throw new \RuntimeException(
                        'No se pudo posicionar el archivo en el offset indicado.'
                    );
                }

                // Leer como máximo 1 MB por ejecución.
                $bytesPendientes = $tamanoActual - $offsetInicial;
                $bytesALeer = min($bytesPendientes, 1048576);

                $contenido = stream_get_contents(
                    $handle,
                    $bytesALeer
                );

                if ($contenido === false) {
                    throw new \RuntimeException(
                        'No se pudo leer el archivo.'
                    );
                }

                if (strlen($contenido) !== $bytesALeer) {
                    throw new \RuntimeException(
                        'La lectura quedó incompleta. Offset conservado.'
                    );
                }

                // Procesar solamente líneas completas.
                $ultimoSalto = strrpos($contenido, "\n");

                if ($ultimoSalto === false) {
                    $lineas = [];
                    $bytesProcesados = 0;
                } else {
                    $contenidoCompleto = substr(
                        $contenido,
                        0,
                        $ultimoSalto + 1
                    );

                    $lineas = explode(
                        "\n",
                        rtrim($contenidoCompleto, "\n")
                    );

                    $bytesProcesados = strlen($contenidoCompleto);
                }

                // Procesar eventos.
                foreach ($lineas as $linea) {

                    // Conservar la línea original para calcular su hash.
                    $lineaOriginal = $linea;

                    // Ignorar bytes nulos y espacios exteriores.
                    $linea = trim($linea, "\0 \t\r\n");

                    if ($linea === '') {
                        continue;
                    }

                    $evento = json_decode($linea, true);

                    if (
                        !is_array($evento) ||
                        json_last_error() !== JSON_ERROR_NONE
                    ) {
                        $jsonInvalidos++;

                        $this->warn(
                            "Se descartó una línea JSON inválida en {$rutaArchivo}."
                        );

                        continue;
                    }

                    $eventosLeidos++;

                    // Ignorar eventos que no sean alertas.
                    if (
                        ($evento['event_type'] ?? null) !== 'alert' ||
                        !isset($evento['alert'])
                    ) {
                        continue;
                    }

                    $sid = $evento['alert']['signature_id'] ?? null;
                    $firma = $evento['alert']['signature'] ?? '';

                    if (!in_array((int) $sid, $sidsPermitidos, true)) {
                        $descartadasPorSid++;
                        continue;
                    }

                    if (!in_array($firma, $firmasPermitidas, true)) {
                        $descartadasPorFirma++;
                        continue;
                    }

                    if (empty($evento['timestamp'])) {
                        continue;
                    }

                    // Convertir fecha al horario de Ciudad de México.
                    $fechaEvento = Carbon::parse(
                        $evento['timestamp']
                    )->setTimezone('America/Mexico_City');

                    // Evaluar horario solamente para el SID 1000005.
                    if ((int) $sid === 1000005) {

                        $diaSemana = $fechaEvento->dayOfWeekIso;
                        $hora = $fechaEvento->format('H:i:s');

                        $fueraHorario = (
                            $diaSemana >= 6 ||
                            $hora < '08:00:00' ||
                            $hora >= '19:00:00'
                        );

                        if (!$fueraHorario) {
                            $descartadasPorHorario++;
                            continue;
                        }
                    }

                    $eventHash = hash('sha256', $lineaOriginal);

                    // Procesar cada alerta de forma transaccional.
                    $resultado = DB::transaction(function () use ($evento, $sid, $firma, $eventHash, $fechaEvento) {

                        $existente = AlertaSuricata::where(
                            'event_hash',
                            $eventHash
                        )->exists();

                        if ($existente) {
                            return 'duplicada';
                        }


                        $srcIp = $evento['src_ip'] ?? null;
                        $destIp = $evento['dest_ip'] ?? null;

                        $httpMethod = $evento['http']['http_method'] ?? null;
                        $httpUrl = $evento['http']['url'] ?? null;
                        $httpStatus = $evento['http']['status'] ?? null;

                        // Buscar la actividad HTTP que corresponde a esta alerta.
                        $actividadHttpId = $this->buscarActividadHttp(
                            $srcIp,
                            $destIp,
                            $httpMethod,
                            $httpUrl,
                            $httpStatus,
                            $fechaEvento
                        );

                        AlertaSuricata::create([
                            'actividad_http_id' => $actividadHttpId,
                            'flow_id' => $evento['flow_id'] ?? null,
                            'src_ip' => $srcIp,
                            'dest_ip' => $destIp,
                            'signature' => $firma,
                            'severity' => $evento['alert']['severity'] ?? null,
                            'sid' => $sid,
                            'fecha_evento' => $fechaEvento,
                            'event_type' => $evento['event_type'],
                            'http_method' => $httpMethod,
                            'http_url' => $httpUrl,
                            'http_status' => $httpStatus,
                            'event_hash' => $eventHash,
                        ]);

                        // Asociar alerta con auditoría.
                        // Evitar que eventos históricos generen bloqueos nuevos.
                        $eventoReciente = $fechaEvento->between(
                            now()->subMinutes(10),
                            now()->addSeconds(30)
                        );

                        if (
                            (int) $sid === 1000001 &&
                            $srcIp &&
                            $eventoReciente
                        ) {

                            $auditoria = AuditoriaExportacion::where(
                                'ip',
                                $srcIp
                            )
                                ->whereNotNull('usuario_id')
                                ->whereBetween('created_at', [
                                    $fechaEvento->copy()->subMinutes(10),
                                    $fechaEvento->copy()->addSeconds(30),
                                ])
                                ->latest('created_at')
                                ->first();

                            if ($auditoria) {

                                $bloqueoActivo = BloqueoExportacion::where(
                                    'usuario_id',
                                    $auditoria->usuario_id
                                )
                                    ->where('bloqueado_hasta', '>', now())
                                    ->exists();

                                if (!$bloqueoActivo) {

                                    BloqueoExportacion::create([
                                        'usuario_id' => $auditoria->usuario_id,
                                        'ip' => $srcIp,
                                        'motivo' => 'Posible extracción masiva de empleados detectada por Suricata (SID 1000001)',
                                        'bloqueado_hasta' => now()->addMinutes(10),
                                    ]);
                                }
                            }
                        }

                        return 'guardada';
                    });

                    if ($resultado === 'duplicada') {
                        $duplicadas++;
                    } else {
                        $alertasGuardadas++;
                    }
                }

                // Verificar que el archivo no haya cambiado durante la lectura.
                $metadatosFinales = fstat($handle);

                clearstatcache(true, $rutaArchivo);
                $datosRutaFinales = @stat($rutaArchivo);

                $archivoSinCambios = (
                    $metadatosFinales !== false &&
                    $datosRutaFinales !== false &&
                    (string) $metadatosFinales['ino'] === $inodeActual &&
                    (string) $datosRutaFinales['ino'] === $inodeActual &&
                    (int) $metadatosFinales['size'] >= (
                        $offsetInicial + $bytesProcesados
                    ) &&
                    (int) $datosRutaFinales['size'] >= (
                        $offsetInicial + $bytesProcesados
                    )
                );

                if (!$archivoSinCambios) {
                    throw new \RuntimeException(
                        'El archivo cambió durante la lectura. Offset conservado.'
                    );
                }

                // Actualizar posición únicamente después de verificar el archivo.
                $estado->file_inode = $inodeActual;
                $estado->file_offset = (
                    $offsetInicial + $bytesProcesados
                );

                $estado->save();

                $this->info(
                    "Posición actualizada: {$rutaArchivo}"
                );

            } catch (Throwable $e) {

                $huboErrores = true;

                $this->error(
                    "Error en {$rutaArchivo}: " . $e->getMessage()
                );

            } finally {

                if (is_resource($handle)) {
                    fclose($handle);
                }
            }
        }

        $this->info("Eventos leídos: {$eventosLeidos}");
        $this->info("Alertas guardadas: {$alertasGuardadas}");
        $this->info("Descartadas por SID: {$descartadasPorSid}");
        $this->info("Descartadas por firma: {$descartadasPorFirma}");
        $this->info("Descartadas por horario: {$descartadasPorHorario}");
        $this->info("Duplicadas: {$duplicadas}");
        $this->info("JSON inválidos descartados: {$jsonInvalidos}");

        return $huboErrores
            ? self::FAILURE
            : self::SUCCESS;
    }


    protected function buscarActividadHttp(
        ?string $srcIp,
        ?string $destIp,
        ?string $httpMethod,
        ?string $httpUrl,
        $httpStatus,
        Carbon $fechaEvento
    ): ?int {

        // Sin los datos esenciales no es posible correlacionar.
        if (!$httpMethod || !$httpUrl) {
            return null;
        }

        // La IP registrada puede coincidir con el origen
        // o con el destino del evento de Suricata.
        $ips = array_values(array_unique(array_filter([
            $srcIp,
            $destIp,
        ])));

        if (empty($ips)) {
            return null;
        }

        // Buscar actividades dentro de una ventana de 5 segundos.
        $fechaInicio = $fechaEvento->copy()->subSeconds(5);
        $fechaFin = $fechaEvento->copy()->addSeconds(5);

        $consulta = ActividadHttp::query()
            ->whereIn('ip', $ips)
            ->where('metodo', $httpMethod)
            ->where(function ($query) use ($httpUrl) {
                $query->where('uri', $httpUrl)
                    ->orWhere('ruta', $httpUrl);
            })
            ->whereBetween('solicitada_en', [
                $fechaInicio,
                $fechaFin,
            ]);

        // Si ambos registros tienen código HTTP,
        // deben coincidir. Se tolera que la actividad no tenga código.
        if ($httpStatus !== null) {
            $consulta->where(function ($query) use ($httpStatus) {
                $query->whereNull('http_status')
                    ->orWhere('http_status', $httpStatus);
            });
        }

        // Calcular la diferencia temporal en microsegundos.
        $fechaSql = $fechaEvento->format('Y-m-d H:i:s.u');

        $candidatas = $consulta
            ->selectRaw(
                'id, ABS(TIMESTAMPDIFF(MICROSECOND, solicitada_en, ?)) AS diferencia_us',
                [$fechaSql]
            )
            ->orderBy('diferencia_us')
            ->limit(2)
            ->get();

        // No se encontró ninguna actividad compatible.
        if ($candidatas->isEmpty()) {
            return null;
        }

        // Si las dos candidatas más cercanas tienen
        // exactamente la misma diferencia, existe ambigüedad.
        if (
            $candidatas->count() > 1 &&
            $candidatas[0]->diferencia_us == $candidatas[1]->diferencia_us
        ) {
            return null;
        }

        // Regresar el ID de la actividad más cercana.
        return (int) $candidatas[0]->id;
    }

}
