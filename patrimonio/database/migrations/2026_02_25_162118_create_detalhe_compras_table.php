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
        Schema::create('detalhe_compras', function (Blueprint $table) {
             $table->id();

            // compra (cabeçalho)
            $table->foreignId('compra_id')
                  ->constrained('compras')
                  ->onDelete('cascade');

            /**
             * No teu cenário de património:
             * - Antes de virar "Ativo", o item pode ser apenas uma descrição.
             * - Depois, podes ligar ao Ativo (opcional).
             */
            $table->foreignId('ativo_id')
                  ->nullable()
                  ->constrained('ativos')
                  ->nullOnDelete();

            // descrição do item (ex: "Computador Dell", "Impressora HP")
            $table->string('descricao');

            // quantidade e valores
            $table->unsignedInteger('quantidade')->default(1);
            $table->decimal('preco_unitario', 15, 2);
            $table->decimal('total', 15, 2);

            // observações por item
            $table->text('obs')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalhe_compras');
    }
};
