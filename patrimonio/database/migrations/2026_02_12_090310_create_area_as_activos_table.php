<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('area_as_activos', function (Blueprint $table) {
            $table->id();
            $table->foreignId( 'ativo_id')->constrained('ativos')->cascadeOnDelete();
            // $table->foreignId('polo_id')->constrained('polos')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_as_activos');
    }
};
