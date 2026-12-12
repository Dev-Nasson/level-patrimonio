<?php
namespace Database\Factories;
use App\Models\Area;
use Illuminate\Database\Eloquent\Factories\Factory;
class AreaFactory extends Factory
{
    protected $model = Area::class;
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Administração','Financeiro','Logística','TI','Operações']).' '.$this->faker->randomDigitNotNull(),
            'status' => $this->faker->randomElement(['Active','Block']),
        ];
    }
}
