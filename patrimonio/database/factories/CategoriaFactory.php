<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Support\PatrimonioCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoriaFactory extends Factory
{
    protected $model = Categoria::class;

    public function definition(): array
    {
        $nomeBase = $this->faker->randomElement(PatrimonioCatalog::categoryNames());

        return [
            'name' => $this->faker->boolean(80) ? $nomeBase : $nomeBase . ' ' . $this->faker->unique()->numberBetween(1, 999),
            'status' => $this->faker->randomElement(['Active', 'Block']),
        ];
    }

    public function fromCatalog(string $name): static
    {
        return $this->state(fn () => ['name' => $name, 'status' => 'Active']);
    }
}
