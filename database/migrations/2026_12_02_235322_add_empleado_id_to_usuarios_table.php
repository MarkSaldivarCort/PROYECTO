<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedInteger('empleado_id')
                ->nullable()
                ->unique();

            $table->foreign('empleado_id')
                ->references('id')
                ->on('empleados')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['empleado_id']);
            $table->dropUnique(['empleado_id']);
            $table->dropColumn('empleado_id');
        });
    }
};