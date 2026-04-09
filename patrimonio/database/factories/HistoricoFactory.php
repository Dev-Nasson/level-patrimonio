<?php
namespace Database\Factories;
use App\Models\Ativo;
use App\Models\Historico;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
class HistoricoFactory extends Factory
{
    protected $model = Historico::class;
    public function definition(): array
    {
        $inicio = $this->faker->dateTimeBetween('-10 months', '-1 month');
        return [
            'ativo_id' => Ativo::factory(),
            'tipo_manutencao' => $this->faker->randomElement(['Preventiva','Corretiva']),
            'user_id' => User::factory(),
            'data_inicio' => $inicio->format('Y-m-d'),
            'data_conclusao' => $this->faker->dateTimeBetween($inicio, 'now')->format('Y-m-d'),
            'custo' => $this->faker->randomFloat(2, 3000, 300000),
            'descricao_servico' => $this->faker->sentence(),
            'observacoes' => $this->faker->optional()->sentence(),
            'created_at' => $inicio,
            'updated_at' => $inicio,
        ];
    }
}
