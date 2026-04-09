<?php
namespace Database\Factories;
use App\Models\Compra;
use App\Models\Fornecedore;
use Illuminate\Database\Eloquent\Factories\Factory;
class CompraFactory extends Factory
{
    protected $model = Compra::class;
    public function definition(): array
    {
        $dataCompra = $this->faker->dateTimeBetween('-12 months', 'now');

        return [
            'fornecedor_id' => Fornecedore::factory(),
            'data_compra' => $dataCompra->format('Y-m-d'),
            'total_compra' => $this->faker->randomFloat(2, 50000, 5000000),
            'status' => $this->faker->randomElement(['Pendente','Em Processo','Entregue','Cancelada']),
            'obs' => $this->faker->optional()->sentence(),
            'created_at' => $dataCompra,
            'updated_at' => $dataCompra,
        ];
    }
}
