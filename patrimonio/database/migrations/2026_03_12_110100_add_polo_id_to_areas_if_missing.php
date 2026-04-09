<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('areas') && !Schema::hasColumn('areas', 'polo_id')) {
            Schema::table('areas', function (Blueprint $table) {
                $table->foreignId('polo_id')->nullable()->after('id')->constrained('polos')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('areas') && Schema::hasColumn('areas', 'polo_id')) {
            Schema::table('areas', function (Blueprint $table) {
                $table->dropConstrainedForeignId('polo_id');
            });
        }
    }
};
