<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Identificar y desvincular usuarios inexistentes.
        DB::table('auditoria_exportaciones')
            ->whereNotNull('usuario_id')
            ->whereNotIn('usuario_id', function ($query) {
                $query->select('id')->from('usuarios');
            })
            ->update(['usuario_id' => null]);

        // Crear la llave foránea.
        Schema::table('auditoria_exportaciones', function (Blueprint $table) {
            $table->foreign(
                'usuario_id',
                'auditoria_exportaciones_usuario_fk'
            )
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('auditoria_exportaciones', function (Blueprint $table) {
            $table->dropForeign(
                'auditoria_exportaciones_usuario_fk'
            );
        });
    }
};
