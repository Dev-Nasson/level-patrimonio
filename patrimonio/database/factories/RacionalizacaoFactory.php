<?php
namespace Database\Factories;
use App\Models\Area;
use App\Models\Ativo;
use App\Models\Racionalizacao;
use Illuminate\Database\Eloquent\Factories\Factory;
class RacionalizacaoFactory extends Factory
{
    protected $model = Racionalizacao::class;
    public function definition(): array
    {
        $createdAt = $this->faker->dateTimeBetween('-12 months', 'now');

        return [
            'ativo_id' => Ativo::factory(),
            'area_id' => Area::factory(),
            'codigo' => strtoupper($this->faker->bothify('RAC-###??')),
            'origem' => $this->faker->randomElement(['Logistica','TI','Financeira','Operacional']),
            'proposta' => $this->faker->randomElement(['Transferir','Substituir','Desativar','Redistribuir','Avaliar a troca']),
            'motivo' => $this->faker->sentence(12),
            'estado' => $this->faker->randomElement(['Pendente','Aprovada','Rejeitada']),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
