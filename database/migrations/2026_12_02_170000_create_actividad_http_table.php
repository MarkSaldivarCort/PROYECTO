<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividad_http', function (Blueprint $table) {
            $table->id();

            // Cuenta de Laravel que realizó la solicitud
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->string('nombre_usuario')->nullable();
            $table->string('tipo_usuario')->nullable();

            // Información de la solicitud HTTP
            $table->string('ip', 45)->nullable();
            $table->string('metodo', 10);
            $table->string('ruta', 255);
            $table->text('uri')->nullable();

            // Fecha y resultado de la solicitud
            $table->timestamp('solicitada_en', 6);
            $table->unsignedSmallInteger('http_status')->nullable();

            $table->timestamps();

            $table->index(
                ['ip', 'metodo', 'ruta', 'solicitada_en'],
                'actividad_http_correlacion_idx'
            );

            $table->index('usuario_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividad_http');
    }
};
