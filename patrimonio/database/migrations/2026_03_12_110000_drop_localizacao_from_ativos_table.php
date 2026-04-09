<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('ativos') && Schema::hasColumn('ativos', 'localizacao')) {
            Schema::table('ativos', function (Blueprint $table) {
                $table->dropColumn('localizacao');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('ativos') && !Schema::hasColumn('ativos', 'localizacao')) {
            Schema::table('ativos', function (Blueprint $table) {
                $table->string('localizacao')->nullable()->after('fornecedor_id');
            });
        }
    }
};
