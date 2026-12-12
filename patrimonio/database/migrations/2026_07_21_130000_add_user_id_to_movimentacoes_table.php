<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('movimentacoes', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('ativo_id')
                ->constrained('users')
                ->nullOnDelete();
        });

        DB::table('movimentacoes')
            ->select(['id', 'ativo_id'])
            ->orderBy('id')
            ->chunkById(100, function ($movimentacoes) {
                $responsaveis = DB::table('ativos')
                    ->whereIn('id', $movimentacoes->pluck('ativo_id'))
                    ->pluck('user_id', 'id');

                foreach ($movimentacoes as $movimentacao) {
                    DB::table('movimentacoes')
                        ->where('id', $movimentacao->id)
                        ->update(['user_id' => $responsaveis[$movimentacao->ativo_id] ?? null]);
                }
            });
    }

    public function down(): void
    {
        Schema::table('movimentacoes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
