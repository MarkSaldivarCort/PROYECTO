<?php
namespace App\Http\Controllers;

use App\Models\AlertaSuricata;
use App\Models\AuditoriaExportacion;

class AlertaSuricataController extends Controller
{
    public function index()
    {
        $alertas = AlertaSuricata::orderBy(
            'fecha_evento',
            'desc'
        )->paginate(20);

        // Contar exportaciones registradas en la tabla de auditoría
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
                'exportaciones'
            )
        );
    }

    public function show($id)
    {
        $alerta = AlertaSuricata::findOrFail($id);

        return view('alertas.show', compact('alerta'));
    }
}
