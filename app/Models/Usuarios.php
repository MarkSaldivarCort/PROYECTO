<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuarios extends Authenticatable implements MustVerifyEmail
{
    use Notifiable, MustVerifyEmailTrait;

    protected $table = 'usuarios';

    protected $fillable = [
        'empleado_id',
        'nombre_de_usuario',
        'password',
        'tipo_usuario',
        'bloqueado',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'bloqueado' => 'boolean',
        ];
    }

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'empleado_id');
    }

    /**
     * Obtener el correo electrónico desde el empleado relacionado.
     */
    public function getEmailForVerification()
    {
        return $this->empleado?->email;
    }

    public function routeNotificationForMail($notification = null)
    {
        return $this->empleado?->email;
    }

    public function actividadesHttp()
    {
        return $this->hasMany(ActividadHttp::class, 'usuario_id');
    }

    public function auditoriasExportacion()
    {
        return $this->hasMany(AuditoriaExportacion::class, 'usuario_id');
    }
}