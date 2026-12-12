<?php

namespace Tests\Feature;

use App\Models\Ativo;
use App\Models\Rentabilizacao;
use App\Models\User;
use App\Support\RelatorioBuilder;
use Database\Seeders\AclSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class RentabilizacaoWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_type_is_normalized_and_auxiliary_status_is_reportable(): void
    {
        $this->seed(AclSeeder::class);

        $superAdmin = User::factory()->superAdmin()->create();
        $ativo = Ativo::factory()->create();

        $this->actingAs($superAdmin)
            ->postJson(route('rentabilizacaos.store'), [
                'ativo_id' => $ativo->id,
                'tipo_rentabilizacao' => 'Aluguer',
                'receita_estimada' => 200000,
                'custos_associados' => 100000,
                'periodo' => 'Mensal',
                'observacoes' => 'Registo auxiliar',
                'status' => Rentabilizacao::STATUS_AUXILIAR,
            ])
            ->assertCreated()
            ->assertJsonPath('data.tipo_rentabilizacao', Rentabilizacao::TIPO_LOCACAO)
            ->assertJsonPath('data.status', Rentabilizacao::STATUS_AUXILIAR);

        $this->assertDatabaseHas('rentabilizacaos', [
            'tipo_rentabilizacao' => Rentabilizacao::TIPO_LOCACAO,
            'status' => Rentabilizacao::STATUS_AUXILIAR,
        ]);

        Rentabilizacao::factory()->create([
            'ativo_id' => $ativo->id,
            'tipo_rentabilizacao' => Rentabilizacao::TIPO_PRODUCAO,
            'status' => Rentabilizacao::STATUS_RENTAVEL,
        ]);

        $report = RelatorioBuilder::build(Request::create('/relatorios', 'GET', [
            'tipo_relatorio' => 'rentabilizacoes',
            'tipo_rentabilizacao' => Rentabilizacao::TIPO_LOCACAO,
            'periodo_rentabilizacao' => 'Mensal',
            'status' => Rentabilizacao::STATUS_AUXILIAR,
        ]));

        $this->assertSame(1, $report['count']);
        $this->assertSame(Rentabilizacao::TIPO_LOCACAO, $report['rows'][0][4]);
        $this->assertSame(Rentabilizacao::STATUS_AUXILIAR, $report['rows'][0][10]);
    }
}
