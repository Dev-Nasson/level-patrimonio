<?php
namespace Database\Factories;
use App\Models\Area;
use App\Models\Polo;
use Illuminate\Database\Eloquent\Factories\Factory;
class AreaFactory extends Factory
{
    protected $model = Area::class;
    public function definition(): array
    {
        return [
            'polo_id' => Polo::factory(),
            'name' => $this->faker->randomElement(['Administração','Financeiro','Logística','TI','Operações']).' '.$this->faker->randomDigitNotNull(),
            'status' => $this->faker->randomElement(['Active','Block']),
        ];
    }
}
