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
        Schema::create('compras', function (Blueprint $table) {
            $table->id();

            // Fornecedor da compra
            $table->foreignId('fornecedor_id')->constrained('fornecedores')->onDelete('cascade');

            // Data da compra
            $table->date('data_compra');

            // Total da compra
            $table->decimal('total_compra', 15, 2)->default(0);

            // Status da compra
            $table->enum('status', [
                'Pendente',
                'Em Processo',
                'Entregue',
                'Cancelada'
            ])->default('Pendente');

            // Observações
            $table->text('obs')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
