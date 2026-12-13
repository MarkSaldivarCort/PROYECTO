<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * 1. Validaciones previas.
         * No modificar la estructura si existen inconsistencias.
         */

        $usuariosSinEmpleado = DB::table('usuarios')
            ->whereNull('empleado_id')
            ->count();

        if ($usuariosSinEmpleado > 0) {
            throw new RuntimeException(
                'Existen usuarios sin empleado asociado.'
            );
        }

        $empleadosInexistentes = DB::table('usuarios')
            ->leftJoin(
                'empleados',
                'usuarios.empleado_id',
                '=',
                'empleados.id'
            )
            ->whereNull('empleados.id')
            ->count();

        if ($empleadosInexistentes > 0) {
            throw new RuntimeException(
                'Existen usuarios asociados a empleados inexistentes.'
            );
        }

        $empleadosInactivos = DB::table('usuarios')
            ->join(
                'empleados',
                'usuarios.empleado_id',
                '=',
                'empleados.id'
            )
            ->where('empleados.estatus', '!=', 'activo')
            ->count();

        if ($empleadosInactivos > 0) {
            throw new RuntimeException(
                'Existen cuentas asociadas a empleados inactivos.'
            );
        }

        $correosVacios = DB::table('empleados')
            ->whereNull('email')
            ->orWhereRaw("TRIM(email) = ''")
            ->count();

        if ($correosVacios > 0) {
            throw new RuntimeException(
                'Existen empleados sin correo electrónico.'
            );
        }

        $correosDuplicados = DB::table('empleados')
            ->selectRaw('LOWER(TRIM(email)) AS correo')
            ->groupByRaw('LOWER(TRIM(email))')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        if ($correosDuplicados > 0) {
            throw new RuntimeException(
                'Existen correos duplicados en empleados.'
            );
        }

        $correosDiferentes = DB::table('usuarios')
            ->join(
                'empleados',
                'usuarios.empleado_id',
                '=',
                'empleados.id'
            )
            ->whereRaw(
                'LOWER(TRIM(usuarios.email)) != LOWER(TRIM(empleados.email))'
            )
            ->count();

        if ($correosDiferentes > 0) {
            throw new RuntimeException(
                'Hay cuentas cuyo correo no coincide con el de su empleado.'
            );
        }

        $usuariosVacios = DB::table('usuarios')
            ->whereRaw("TRIM(nombre_de_usuario) = ''")
            ->count();

        if ($usuariosVacios > 0) {
            throw new RuntimeException(
                'Existen nombres de usuario vacíos.'
            );
        }

        $nombresDuplicados = DB::table('usuarios')
            ->selectRaw('LOWER(TRIM(nombre_de_usuario)) AS nombre')
            ->groupByRaw('LOWER(TRIM(nombre_de_usuario))')
            ->havingRaw('COUNT(*) > 1')
            ->count();

        if ($nombresDuplicados > 0) {
            throw new RuntimeException(
                'Existen nombres de usuario duplicados.'
            );
        }

        /*
         * 2. Normalizar los correos de empleados.
         */

        DB::table('empleados')->update([
            'email' => DB::raw('LOWER(TRIM(email))'),
        ]);

        /*
         * 3. Eliminar la relación anterior.
         * La restricción UNIQUE de empleado_id se conserva.
         */

        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign('usuarios_empleado_id_foreign');
            $table->dropUnique('usuarios_email_unique');
        });

        /*
         * 4. Hacer obligatorio empleado_id y establecer
         * una relación que impida borrar empleados vinculados.
         */

        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedInteger('empleado_id')
                ->nullable(false)
                ->change();

            $table->foreign('empleado_id')
                ->references('id')
                ->on('empleados')
                ->restrictOnDelete();

            $table->unique(
                'nombre_de_usuario',
                'usuarios_nombre_de_usuario_unique'
            );
        });

        /*
         * 5. El correo del empleado será obligatorio y único.
         */

        Schema::table('empleados', function (Blueprint $table) {
            $table->string('email', 150)
                ->nullable(false)
                ->change();

            $table->unique('email', 'empleados_email_unique');
        });

        /*
         * 6. Eliminar datos personales duplicados de usuarios.
         */

        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn([
                'nombres',
                'apellidos',
                'email',
                'telefono',
            ]);
        });
    }

    public function down(): void
    {
        /*
         * 1. Restaurar las columnas personales.
         * Primero se agregan como nullable para poder rellenarlas.
         */

        Schema::table('usuarios', function (Blueprint $table) {
            $table->string('nombres', 255)->nullable();
            $table->string('apellidos', 255)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('telefono', 255)->nullable();
        });

        /*
         * 2. Recuperar los datos desde empleados.
         */

        DB::table('usuarios')
            ->join(
                'empleados',
                'usuarios.empleado_id',
                '=',
                'empleados.id'
            )
            ->update([
                'usuarios.nombres' => DB::raw('empleados.nombres'),
                'usuarios.apellidos' => DB::raw('empleados.apellidos'),
                'usuarios.email' => DB::raw('empleados.email'),
                'usuarios.telefono' => DB::raw('empleados.telefono'),
            ]);

        /*
         * 3. Restaurar la obligatoriedad de los campos originales.
         */

        Schema::table('usuarios', function (Blueprint $table) {
            $table->string('nombres', 255)->nullable(false)->change();
            $table->string('apellidos', 255)->nullable(false)->change();
            $table->string('email', 255)->nullable(false)->change();
            $table->string('telefono', 255)->nullable(false)->change();
        });

        /*
         * 4. Restaurar las restricciones anteriores.
         */

        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign('usuarios_empleado_id_foreign');
            $table->dropUnique('usuarios_nombre_de_usuario_unique');
        });

        Schema::table('empleados', function (Blueprint $table) {
            $table->dropUnique('empleados_email_unique');

            $table->string('email', 150)
                ->nullable()
                ->change();
        });

        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedInteger('empleado_id')
                ->nullable()
                ->change();

            $table->unique('email', 'usuarios_email_unique');

            $table->foreign('empleado_id')
                ->references('id')
                ->on('empleados')
                ->nullOnDelete();
        });
    }
};
