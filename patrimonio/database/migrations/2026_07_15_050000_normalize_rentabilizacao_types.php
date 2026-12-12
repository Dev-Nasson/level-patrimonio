<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->replace(['Aluguer', 'Aluguel'], 'Locação');
        $this->replace(['Partilha', 'Partilha interna'], 'Produção');
        $this->replace(['Revenda', 'Serviço', 'Servico', 'Servicos', 'Uso interno'], 'Serviços');
    }

    public function down(): void
    {
        $this->replace(['Locação'], 'Aluguer');
        $this->replace(['Produção'], 'Partilha interna');
        $this->replace(['Serviços'], 'Revenda');
    }

    private function replace(array $from, string $to): void
    {
        DB::table('rentabilizacaos')
            ->whereIn('tipo_rentabilizacao', $from)
            ->update(['tipo_rentabilizacao' => $to]);
    }
};
