<?php

namespace Tests\Feature;

use App\Models\Area;
use App\Models\AreaAsPolo;
use App\Models\Ativo;
use App\Models\Movimentacoe;
use App\Models\Polo;
use App\Models\Programa;
use App\Models\Racionalizacao;
use App\Models\Rentabilizacao;
use App\Support\RelatorioBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class OperationalSoftDeletesTest extends TestCase
{
    use RefreshDatabase;

    public function test_operational_records_and_locations_are_soft_deleted_with_history_preserved(): void
    {
        $area = Area::factory()->create(['status' => 'Active']);
        $polo = Polo::factory()->create(['status' => 'Active']);
        $vinculo = AreaAsPolo::factory()->create([
            'area_id' => $area->id,
            'polo_id' => $polo->id,
        ]);
        $ativo = Ativo::factory()->create(['area_id' => $vinculo->id]);

        $programa = Programa::factory()->create([
            'ativo_id' => $ativo->id,
            'area_id' => $area->id,
        ]);
        $movimentacao = Movimentacoe::factory()->create([
            'ativo_id' => $ativo->id,
            'area_origen_id' => $vinculo->id,
            'area_destino_id' => $vinculo->id,
        ]);
        $rentabilizacao = Rentabilizacao::factory()->create(['ativo_id' => $ativo->id]);
        $racionalizacao = Racionalizacao::factory()->create([
            'ativo_id' => $ativo->id,
            'area_id' => $area->id,
        ]);

        $programa->delete();
        $movimentacao->delete();
        $rentabilizacao->delete();
        $racionalizacao->delete();
        $area->delete();
        $polo->delete();

        foreach ([
            $programa,
            $movimentacao,
            $rentabilizacao,
            $racionalizacao,
            $area,
            $polo,
            $vinculo,
        ] as $record) {
            $this->assertSoftDeleted($record);
            $this->assertNull($record->newQuery()->find($record->getKey()));
            $this->assertNotNull($record->newQuery()->withTrashed()->find($record->getKey()));
        }

        $this->assertTrue($ativo->fresh()->area->trashed());
        $this->assertTrue(
            Programa::withTrashed()->findOrFail($programa->id)->area->trashed()
        );
        $this->assertTrue(
            Movimentacoe::withTrashed()->findOrFail($movimentacao->id)->areaOrigem->trashed()
        );
        $this->assertTrue(
            Racionalizacao::withTrashed()->findOrFail($racionalizacao->id)->area->trashed()
        );
    }

    public function test_asset_report_has_no_status_column_and_is_ordered_descending(): void
    {
        $older = Ativo::factory()->create(['created_at' => now()->subDay()]);
        $newer = Ativo::factory()->create(['created_at' => now()]);

        $report = RelatorioBuilder::build(Request::create('/relatorios', 'GET', [
            'tipo_relatorio' => 'ativos',
        ]));

        $this->assertNotContains('Status', $report['columns']);
        $this->assertCount(count($report['columns']), $report['rows'][0]);
        $this->assertSame($newer->etiqueta, $report['rows'][0][1]);
        $this->assertSame($older->etiqueta, $report['rows'][1][1]);
    }
}
