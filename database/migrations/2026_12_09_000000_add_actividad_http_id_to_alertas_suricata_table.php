
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alertas_suricata', function (Blueprint $table) {
            $table->foreignId('actividad_http_id')
                ->nullable()
                ->after('id')
                ->constrained('actividad_http')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('alertas_suricata', function (Blueprint $table) {
            $table->dropForeign(['actividad_http_id']);
            $table->dropColumn('actividad_http_id');
        });
    }
};
