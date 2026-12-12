<?php
namespace Database\Factories;
use App\Models\AreaAsPolo;
use App\Models\Ativo;
use App\Models\Movimentacoe;
use Illuminate\Database\Eloquent\Factories\Factory;
class MovimentacoeFactory extends Factory
{
    protected $model = Movimentacoe::class;
    public function definition(): array
    {
        $dataMovimentacao = $this->faker->dateTimeBetween('-12 months', 'now');

        return [
            'ativo_id' => Ativo::factory(),
            'area_origen_id' => AreaAsPolo::factory(),
            'area_destino_id' => AreaAsPolo::factory(),
            'data_movimentacao' => $dataMovimentacao->format('Y-m-d'),
            'motivo' => $this->faker->sentence(),
            'status' => $this->faker->randomElement(['Pendente','Concluída','Em trânsito']),
            'created_at' => $dataMovimentacao,
            'updated_at' => $dataMovimentacao,
        ];
    }
}
