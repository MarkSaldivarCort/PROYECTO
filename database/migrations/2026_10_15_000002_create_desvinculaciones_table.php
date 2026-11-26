
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desvinculaciones', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');

            $table->unsignedInteger('empleado_id');
            $table->unsignedBigInteger('responsable_id')->nullable();

            $table->date('fecha_baja');

            $table->string('motivo', 255);
            $table->text('observaciones')->nullable();

            $table->decimal('finiquito', 12, 2)->default(0.00);

            $table->index(
                'empleado_id',
                'idx_desvinculaciones_empleado'
            );

            $table->index(
                'responsable_id',
                'idx_desvinculaciones_responsable'
            );

            $table->foreign('empleado_id', 'fk_desvinculaciones_empleado')
                  ->references('id')
                  ->on('empleados')
                  ->onUpdate('cascade');

            $table->foreign('responsable_id', 'fk_desvinculaciones_responsable')
                  ->references('id')
                  ->on('usuarios')
                  ->nullOnDelete()
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desvinculaciones');
    }
};
