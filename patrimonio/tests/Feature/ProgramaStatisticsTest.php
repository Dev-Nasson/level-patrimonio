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

class ProgramaStatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_program_statistics_use_the_same_explicit_status_as_the_table_filter(): void
    {
        $this->seed(AclSeeder::class);

        $superAdmin = User::factory()->superAdmin()->create();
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

        foreach (['Pendente', 'Em Andamento', 'Concluida', 'Vencida'] as $status) {
            Programa::create([
                'ativo_id' => $ativo->id,
                'area_id' => $area->id,
                'user_id' => $tecnico->id,
                'tipo_manutencao' => 'Preventiva',
                'prioridade' => 'Media',
                'data_programada' => now()->subMonth()->toDateString(),
                'data_proxima' => now()->addMonth()->toDateString(),
                'data_conclusao' => $status === 'Concluida' ? now()->subDays(5)->toDateString() : null,
                'custo' => 10000,
                'frequencia' => 'Mensal',
                'descricao' => "Programa {$status}",
                'status' => $status,
            ]);
        }

        $this->actingAs($superAdmin)
            ->getJson(route('programas.index'))
            ->assertOk()
            ->assertJsonPath('stats.total_programadas', 4)
            ->assertJsonPath('stats.pendentes', 1)
            ->assertJsonPath('stats.em_andamento', 1)
            ->assertJsonPath('stats.concluidas', 1)
            ->assertJsonPath('stats.vencidas', 1);

        $this->assertSame([
            'total_programadas' => 4,
            'pendentes' => 1,
            'em_andamento' => 1,
            'concluidas' => 1,
            'vencidas' => 1,
        ], Programa::statistics());

        $this->actingAs($superAdmin)
            ->postJson(route('programas.store'), [
                'ativo_id' => $ativo->id,
                'area_id' => $area->id,
                'user_id' => $tecnico->id,
                'tipo_manutencao' => 'Preventiva',
                'prioridade' => 'Media',
                'data_programada' => now()->toDateString(),
                'data_proxima' => now()->addMonth()->toDateString(),
                'data_conclusao' => now()->addDay()->toDateString(),
                'custo' => 5000,
                'frequencia' => 'Mensal',
                'descricao' => 'Conclusão futura inválida',
                'status' => Programa::STATUS_CONCLUIDA,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('data_conclusao');
    }
}
