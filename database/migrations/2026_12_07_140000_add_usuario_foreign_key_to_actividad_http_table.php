<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('actividad_http', function (Blueprint $table) {
            $table->foreign('usuario_id', 'actividad_http_usuario_fk')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('actividad_http', function (Blueprint $table) {
            $table->dropForeign('actividad_http_usuario_fk');
        });
    }
};
