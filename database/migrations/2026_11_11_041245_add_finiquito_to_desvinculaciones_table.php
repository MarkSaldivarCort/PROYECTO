<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (
            Schema::hasTable('desvinculaciones') &&
            !Schema::hasColumn('desvinculaciones', 'finiquito')
        ) {
            Schema::table('desvinculaciones', function (Blueprint $table) {
                $table->decimal('finiquito', 12, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        // Intencionalmente vacío.
        // La tabla desvinculaciones se administra mediante SQL externo.
    }
};