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
        Schema::create('rentabilizacaos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ativo_id')->constrained('ativos')->cascadeOnDelete();
            $table->string('tipo_rentabilizacao');
            $table->string('receita_estimada');
            $table->string('custos_associados');
            $table->string('roi_calculado');
            $table->string('periodo');
            $table->string('status');
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rentabilizacaos');
    }
};
