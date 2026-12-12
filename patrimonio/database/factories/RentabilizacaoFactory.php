<?php
namespace Database\Factories;
use App\Models\Ativo;
use App\Models\Rentabilizacao;
use Illuminate\Database\Eloquent\Factories\Factory;
class RentabilizacaoFactory extends Factory
{
    protected $model = Rentabilizacao::class;
    public function definition(): array
    {
        $receita = $this->faker->randomFloat(2, 10000, 2000000);
        $custo = $this->faker->randomFloat(2, 5000, $receita);
        $roi = $custo > 0 ? (($receita - $custo) / $custo) * 100 : 0;
        $createdAt = $this->faker->dateTimeBetween('-12 months', 'now');

        return [
            'ativo_id' => Ativo::factory(),
            'tipo_rentabilizacao' => $this->faker->randomElement(Rentabilizacao::tipoOptions()),
            'receita_estimada' => number_format($receita, 2, '.', ''),
            'custos_associados' => number_format($custo, 2, '.', ''),
            'roi_calculado' => number_format($roi, 2, '.', ''),
            'periodo' => $this->faker->randomElement(Rentabilizacao::periodoOptions()),
            'observacoes' => $this->faker->optional()->sentence(),
            'status' => $this->faker->randomElement([
                Rentabilizacao::STATUS_RENTAVEL,
                Rentabilizacao::STATUS_NAO_RENTAVEL,
                Rentabilizacao::STATUS_AUXILIAR,
            ]),
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}

