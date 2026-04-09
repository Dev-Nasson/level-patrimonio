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
        Schema::create('fornecedores', function (Blueprint $table) {
            $table->id(); // Campo 'id' como chave primária
            $table->string('nome');
            $table->string('contacto');
            $table->string('email');
            $table->string('endereco');
            $table->string('ponto_focal');
            $table->text('obs')->nullable(); // Observações podem ser nulas
            $table->enum('status', ['Active', 'Block'])->default('Active'); // ADICIONADO
            $table->timestamps(); // Campos 'created_at' e 'updated_at'
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fornecedores');
    }
};
