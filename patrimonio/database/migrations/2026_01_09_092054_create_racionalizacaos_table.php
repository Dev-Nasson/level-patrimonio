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
        Schema::create('racionalizacaos', function (Blueprint $table) {
           $table->id();
            $table->foreignId('ativo_id')->constrained('ativos')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();

            $table->string('codigo');
            $table->string('origem');     // Logistica / TI / Financeira
            $table->string('proposta');   // Transferir / Substituir / Desativar / Redistribuir / Avaliar a troca
            $table->string('estado');     // Pendente / Aprovada / Rejeitada

            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('racionalizacaos');
    }
};
