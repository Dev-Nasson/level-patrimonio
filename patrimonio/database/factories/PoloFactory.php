<?php
namespace Database\Factories;
use App\Models\Polo;
use Illuminate\Database\Eloquent\Factories\Factory;
class PoloFactory extends Factory
{
    protected $model = Polo::class;
    public function definition(): array
    {
        return [
            'name' => 'Polo '.$this->faker->city(),
            'status' => $this->faker->randomElement(['Active','Block']),
        ];
    }
}
