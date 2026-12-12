<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('ativos') && ! Schema::hasColumn('ativos', 'regime_amortizacao')) {
            Schema::table('ativos', function (Blueprint $table) {
                $table->string('regime_amortizacao')->default('normal')->after('metodo_depreciacao');
            });
        }

        if (Schema::hasTable('ativos') && Schema::hasColumn('ativos', 'regime_amortizacao')) {
            DB::table('ativos')
                ->whereNull('regime_amortizacao')
                ->update(['regime_amortizacao' => 'normal']);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('ativos') && Schema::hasColumn('ativos', 'regime_amortizacao')) {
            Schema::table('ativos', function (Blueprint $table) {
                $table->dropColumn('regime_amortizacao');
            });
        }
    }
};
