
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
            $table->charset = 'utf8mb4';
            $table->collation = 'utf8mb4_unicode_ci';

            $table->increments('id');

            $table->string('nombres', 100);
            $table->string('apellidos', 120);

            $table->string('rfc', 13)->unique('uk_empleados_rfc');
            $table->string('curp', 18)->unique('uk_empleados_curp');
            $table->string('nss', 11)->unique('uk_empleados_nss');

            $table->string('puesto', 100);
            $table->string('departamento', 100);

            $table->decimal('salario', 12, 2)->default(0.00);

            $table->string('email', 150)->nullable();
            $table->string('telefono', 20)->nullable();

            $table->enum('estatus', ['activo', 'inactivo'])
                  ->default('activo');

            $table->date('fecha_ingreso');
            $table->date('fecha_baja')->nullable();

            $table->index('departamento', 'idx_empleados_departamento');
            $table->index('estatus', 'idx_empleados_estatus');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
