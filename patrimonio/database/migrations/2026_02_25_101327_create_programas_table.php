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
        Schema::create('programas', function (Blueprint $table) {
            $table->id();
            // Relacionamento com Ativos
            $table->foreignId('ativo_id')->constrained('ativos')->onDelete('cascade');
            $table->foreignId('area_id')->constrained('areas')->onDelete('cascade');
            // Técnico responsável
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Tipo de manutenção (Preventiva / Corretiva)
            $table->string('tipo_manutencao');
            // Prioridade
            $table->enum('prioridade', ['Baixa', 'Media', 'Alta'])->default('Media');
            $table->date('data_conclusao')->nullable();
            $table->decimal('custo', 15, 2)->default(0);
            // Datas
            $table->date('data_programada');
            $table->date('data_proxima')->nullable();
            // Frequência (Mensal, Trimestral, Semestral, Anual)
            $table->string('frequencia')->nullable();
            // Descrição das tarefas
            $table->text('descricao')->nullable();
            // Status
            $table->enum('status', [
                'Pendente',
                'Em Andamento',
                'Concluida',
                'Vencida'
            ])->default('Pendente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programas');
    }
};
