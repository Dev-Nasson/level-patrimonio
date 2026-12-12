<?php
namespace Database\Factories;
use App\Models\Fornecedore;
use Illuminate\Database\Eloquent\Factories\Factory;
class FornecedoreFactory extends Factory
{
    protected $model = Fornecedore::class;
    public function definition(): array
    {
        return [
            'nome' => $this->faker->company(),
            'contacto' => $this->faker->phoneNumber(),
            'email' => $this->faker->unique()->companyEmail(),
            'endereco' => $this->faker->address(),
            'ponto_focal' => $this->faker->name(),
            'obs' => $this->faker->optional()->sentence(),
            'status' => $this->faker->randomElement(['Active','Block']),
        ];
    }
}
