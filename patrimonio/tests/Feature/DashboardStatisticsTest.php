<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\AreaAsPolo;
use App\Models\Ativo;
use App\Models\Polo;
use App\Models\Programa;
use App\Models\User;
use Database\Seeders\AclSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_the_same_maintenance_status_counts_as_programs(): void
    {
        $this->seed(AclSeeder::class);

        $admin = User::factory()->superAdmin()->create();
        $tecnico = User::factory()->create();
        $area = Area::factory()->create();
        $vinculo = AreaAsPolo::factory()->create([
            'area_id' => $area->id,
            'polo_id' => Polo::factory(),
        ]);
        $ativo = Ativo::factory()->create([
            'area_id' => $vinculo->id,
            'user_id' => $tecnico->id,
        ]);

        $createPrograma = function (
            string $status,
            ?string $dataConclusao = null,
            float $custo = 1000
        ) use ($ativo, $area, $tecnico): void {
            Programa::create([
                'ativo_id' => $ativo->id,
                'area_id' => $area->id,
                'user_id' => $tecnico->id,
                'tipo_manutencao' => 'Preventiva',
                'prioridade' => 'Media',
                'data_programada' => now()->subMonth()->toDateString(),
                'data_proxima' => now()->addMonth()->toDateString(),
                'data_conclusao' => $status === Programa::STATUS_CONCLUIDA
                    ? ($dataConclusao ?? now()->toDateString())
                    : null,
                'custo' => $custo,
                'frequencia' => 'Mensal',
                'descricao' => "Programa {$status}",
                'status' => $status,
            ]);
        };

        foreach ([
            Programa::STATUS_PENDENTE,
            Programa::STATUS_PENDENTE,
            Programa::STATUS_VENCIDA,
            Programa::STATUS_VENCIDA,
            Programa::STATUS_VENCIDA,
            Programa::STATUS_EM_ANDAMENTO,
            Programa::STATUS_CONCLUIDA,
        ] as $status) {
            $createPrograma($status);
        }

        // Um estado inconsistente já existente não pode antecipar custo futuro.
        $createPrograma(Programa::STATUS_CONCLUIDA, now()->addDay()->toDateString(), 9000);

        $valorPatrimonial = (float) ($ativo->fresh()->valor_atual ?? $ativo->valor_aquisicao);
        $valorAquisicao = (float) $ativo->valor_aquisicao;

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('valorPatrimonial', fn ($value) => abs($value - $valorPatrimonial) < 0.01)
            ->assertViewHas('valorAquisicao', fn ($value) => abs($value - $valorAquisicao) < 0.01)
            ->assertViewHas('totalProgramas', 8)
            ->assertViewHas('manutencoesPendentes', 2)
            ->assertViewHas('manutencoesEmAndamento', 1)
            ->assertViewHas('manutencoesConcluidas', 2)
            ->assertViewHas('manutencoesVencidas', 3)
            ->assertViewHas('percentualExecucaoManutencao', 25.0)
            ->assertViewHas('percentualManutencoesVencidas', 37.5)
            ->assertViewHas('custosSeries', fn ($series) => abs((float) $series->last() - 1000) < 0.01);

        $this->assertSame(1, Programa::completedThrough()->count());

        $this->actingAs($admin)
            ->getJson(route('ativos.index'))
            ->assertOk()
            ->assertJsonPath('stats.valor_total_atual', fn ($value) => abs((float) $value - $valorPatrimonial) < 0.01)
            ->assertJsonPath('stats.valor_total', fn ($value) => abs((float) $value - $valorAquisicao) < 0.01);
    }
}
