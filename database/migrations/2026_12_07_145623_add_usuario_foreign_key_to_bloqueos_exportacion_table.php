<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Primero permitir valores NULL.
        Schema::table('bloqueos_exportacion', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')
                ->nullable()
                ->change();
        });

        // Desvincular registros asociados a usuarios inexistentes.
        DB::table('bloqueos_exportacion')
            ->whereNotNull('usuario_id')
            ->whereNotIn('usuario_id', function ($query) {
                $query->select('id')->from('usuarios');
            })
            ->update(['usuario_id' => null]);

        // Crear la llave foránea.
        Schema::table('bloqueos_exportacion', function (Blueprint $table) {
            $table->foreign(
                'usuario_id',
                'bloqueos_exportacion_usuario_fk'
            )
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('bloqueos_exportacion', function (Blueprint $table) {
            $table->dropForeign(
                'bloqueos_exportacion_usuario_fk'
            );
        });

        // Se conserva la nulabilidad para proteger el historial.
    }
};
