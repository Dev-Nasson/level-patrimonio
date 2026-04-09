<?php

namespace Database\Factories;

use App\Models\Marca;
use App\Models\Modelo;
use App\Support\PatrimonioCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

class ModeloFactory extends Factory
{
    protected $model = Modelo::class;

    public function definition(): array
    {
        $marca = Marca::query()->with('categoria')->inRandomOrder()->first() ?? Marca::factory()->create();
        $modelos = PatrimonioCatalog::modelos($marca->categoria ?? null, $marca->name);

        return [
            'marca_id' => $marca->id,
            'name' => $this->faker->randomElement($modelos ?: [strtoupper($this->faker->bothify('MOD-###??'))]),
            'status' => $this->faker->randomElement(['Active', 'Block']),
        ];
    }
}
