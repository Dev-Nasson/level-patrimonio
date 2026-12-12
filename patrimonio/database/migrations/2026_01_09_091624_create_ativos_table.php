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

        Schema::create('ativos', function (Blueprint $table) {

            $table->id();
            $table->string('etiqueta')->unique();
            $table->string('descricao');

            $table->foreignId('categoria_id')->constrained();
            $table->foreignId('subcategoria_id')->nullable()->constrained();
            $table->foreignId('marca_id')->constrained();
            $table->foreignId('modelo_id')->constrained();

            $table->foreignId('user_id')->constrained(); // responsável
            $table->foreignId('area_id')->constrained(); // agora é ID
            $table->foreignId('fornecedor_id')->nullable()->constrained('fornecedores'); // agora é ID

            $table->string('localizacao');
            $table->string('nivel');

            $table->decimal('valor_aquisicao', 15, 2);
            $table->date('data_aquisicao')->nullable();

            // nova vida útil em ANOS (melhor que string "3 anos")
            $table->unsignedSmallInteger('vida_util_anos')->nullable();

            $table->decimal('valor_residual', 15, 2)->default(0);

            // método (por enquanto linear)
            $table->string('metodo_depreciacao')->default('linear');
            $table->string('regime_amortizacao')->default('normal');

            // calculados (guardados para estatísticas rápidas)
            $table->decimal('taxa_amortizacao', 6, 2)->nullable(); // ex: 20.00
            $table->decimal('depreciacao_acumulada', 15, 2)->default(0);
            $table->decimal('valor_atual', 15, 2)->nullable();


            $table->string('arquivo_fotografico')->nullable();
            $table->json('documentos_relacionados')->nullable();

            $table->string('estado')->nullable();
            $table->string('status')->nullable();
            $table->integer('intervalo_manutencao')->nullable();
            $table->string('intervalo_tipo')->nullable();
            $table->date('proxima_manutencao')->nullable();

            $table->boolean('manutencao_racionalizavel')->default(false);
            $table->text('observacoes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ativos');
    }
};
