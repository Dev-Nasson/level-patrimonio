<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
        
        Schema::create('area_as_polos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')->constrained('areas')->cascadeOnDelete();
            $table->foreignId('polo_id')->constrained('polos')->cascadeOnDelete();
            $table->string('status')->default('Active');
            $table->timestamps();
            $table->unique(['area_id', 'polo_id']);
        });

        // Preserva os vínculos e os IDs já usados pelos activos.
        DB::table('areas')->orderBy('id')->each(function ($area) {
            DB::table('area_as_polos')->insert([
                'id' => $area->id,
                'area_id' => $area->id,
                'polo_id' => $area->polo_id,
                'status' => $area->status,
                'created_at' => $area->created_at,
                'updated_at' => $area->updated_at,
            ]);
        });

        Schema::table('ativos', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->foreign('area_id')->references('id')->on('area_as_polos')->restrictOnDelete();
        });

        Schema::table('areas', function (Blueprint $table) {
            $table->dropForeign(['polo_id']);
            $table->dropColumn('polo_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('areas', function (Blueprint $table) {
            $table->foreignId('polo_id')->nullable()->after('id')->constrained('polos')->cascadeOnDelete();
        });

        DB::table('area_as_polos')->orderBy('id')->each(function ($vinculo) {
            DB::table('areas')
                ->where('id', $vinculo->area_id)
                ->whereNull('polo_id')
                ->update(['polo_id' => $vinculo->polo_id]);

            DB::table('ativos')
                ->where('area_id', $vinculo->id)
                ->update(['area_id' => $vinculo->area_id]);

            DB::table('movimentacoes')
                ->where('area_origen_id', $vinculo->id)
                ->update(['area_origen_id' => $vinculo->area_id]);

            DB::table('movimentacoes')
                ->where('area_destino_id', $vinculo->id)
                ->update(['area_destino_id' => $vinculo->area_id]);
        });

        Schema::table('ativos', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->foreign('area_id')->references('id')->on('areas')->restrictOnDelete();
        });

        Schema::dropIfExists('area_as_polos');
    }
};
