<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActividadHttp extends Model
{
    protected $table = 'actividad_http';

    protected $fillable = [
        'usuario_id',
        'nombre_usuario',
        'tipo_usuario',
        'ip',
        'metodo',
        'ruta',
        'uri',
        'solicitada_en',
        'http_status',
    ];

    protected function casts(): array
    {
        return [
            'solicitada_en' => 'datetime',
            'http_status' => 'integer',
        ];
    }
}
