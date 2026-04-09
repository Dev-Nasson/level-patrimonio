<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ativos', function (Blueprint $table) {
            if (!Schema::hasColumn('ativos', 'dados_especificos')) {
                $table->json('dados_especificos')->nullable()->after('documentos_relacionados');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ativos', function (Blueprint $table) {
            if (Schema::hasColumn('ativos', 'dados_especificos')) {
                $table->dropColumn('dados_especificos');
            }
        });
    }
};
