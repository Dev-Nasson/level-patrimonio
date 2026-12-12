<?php

namespace Tests\Unit;

use App\Models\Ativo;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AtivoAmortizacaoRegimeTest extends TestCase
{
    public function test_calcula_taxa_e_depreciacao_normal(): void
    {
        $ativo = $this->novoAtivo(Ativo::REGIME_NORMAL);

        $ativo->recalcularAmortizacao(Carbon::parse('2026-01-01'));

        $this->assertEqualsWithDelta(20.00, (float) $ativo->taxa_amortizacao, 0.01);
        $this->assertEqualsWithDelta(200000.00, (float) $ativo->depreciacao_acumulada, 0.01);
        $this->assertEqualsWithDelta(800000.00, (float) $ativo->valor_atual, 0.01);
    }

    public function test_calcula_taxa_e_depreciacao_majorada_para_dois_turnos(): void
    {
        $ativo = $this->novoAtivo(Ativo::REGIME_2_TURNOS);

        $ativo->recalcularAmortizacao(Carbon::parse('2026-01-01'));

        $this->assertEqualsWithDelta(25.00, (float) $ativo->taxa_amortizacao, 0.01);
        $this->assertEqualsWithDelta(250000.00, (float) $ativo->depreciacao_acumulada, 0.01);
        $this->assertEqualsWithDelta(750000.00, (float) $ativo->valor_atual, 0.01);
    }

    public function test_calcula_taxa_e_depreciacao_majorada_para_laboracao_continua(): void
    {
        $ativo = $this->novoAtivo(Ativo::REGIME_LABORACAO_CONTINUA);

        $ativo->recalcularAmortizacao(Carbon::parse('2026-01-01'));

        $this->assertEqualsWithDelta(30.00, (float) $ativo->taxa_amortizacao, 0.01);
        $this->assertEqualsWithDelta(300000.00, (float) $ativo->depreciacao_acumulada, 0.01);
        $this->assertEqualsWithDelta(700000.00, (float) $ativo->valor_atual, 0.01);
    }

    public function test_depreciacao_nunca_ultrapassa_base_depreciavel(): void
    {
        $ativo = new Ativo([
            'valor_aquisicao' => 1000000,
            'data_aquisicao' => '2024-01-01',
            'vida_util_anos' => 1,
            'valor_residual' => 50000,
            'metodo_depreciacao' => 'linear',
            'regime_amortizacao' => Ativo::REGIME_LABORACAO_CONTINUA,
        ]);

        $ativo->recalcularAmortizacao(Carbon::parse('2026-01-01'));

        $this->assertEqualsWithDelta(950000.00, (float) $ativo->depreciacao_acumulada, 0.01);
        $this->assertEqualsWithDelta(50000.00, (float) $ativo->valor_atual, 0.01);
    }

    private function novoAtivo(string $regime): Ativo
    {
        return new Ativo([
            'valor_aquisicao' => 1000000,
            'data_aquisicao' => '2025-01-01',
            'vida_util_anos' => 5,
            'valor_residual' => 0,
            'metodo_depreciacao' => 'linear',
            'regime_amortizacao' => $regime,
        ]);
    }
}
