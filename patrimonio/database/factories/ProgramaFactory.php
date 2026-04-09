<?php
namespace Database\Factories;
use App\Models\Area;
use App\Models\Ativo;
use App\Models\Programa;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
class ProgramaFactory extends Factory
{
    protected $model = Programa::class;
    public function definition(): array
    {
        $programada = $this->faker->dateTimeBetween('-4 months', '+2 months');
        $status = $this->faker->randomElement(['Pendente','Em Andamento','Concluida','Vencida']);
        return [
            'ativo_id' => Ativo::factory(),
            'area_id' => Area::factory(),
            'user_id' => User::factory(),
            'tipo_manutencao' => $this->faker->randomElement(['Preventiva','Corretiva']),
            'prioridade' => $this->faker->randomElement(['Baixa','Media','Alta']),
            'data_conclusao' => $status === 'Concluida' ? $this->faker->dateTimeBetween($programada, 'now')->format('Y-m-d') : null,
            'custo' => $this->faker->randomFloat(2, 5000, 500000),
            'data_programada' => $programada->format('Y-m-d'),
            'data_proxima' => $this->faker->dateTimeBetween('+1 week', '+6 months')->format('Y-m-d'),
            'frequencia' => $this->faker->randomElement(['Mensal','Trimestral','Semestral','Anual']),
            'descricao' => $this->faker->sentence(),
            'status' => $status,
            'created_at' => $programada,
            'updated_at' => $programada,
        ];
    }
}
