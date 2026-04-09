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
        Schema::create('historicos', function (Blueprint $table) {
            $table->id();
            // Relacionamento com Ativos
            $table->foreignId('ativo_id')->constrained('ativos')->onDelete('cascade');
            // Tipo de manutenção (Preventiva / Corretiva)
            $table->enum('tipo_manutencao', ['Preventiva', 'Corretiva']);
            // Técnico responsável
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Datas
            $table->date('data_inicio');
            $table->date('data_conclusao');
            // Custo da manutenção
            $table->decimal('custo', 15, 2)->default(0);
            // Descrição do serviço executado
            $table->text('descricao_servico')->nullable();
            // Observações adicionais
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historicos');
    }
};
