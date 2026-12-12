<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Marca;
use App\Support\PatrimonioCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

class MarcaFactory extends Factory
{
    protected $model = Marca::class;

    public function definition(): array
    {
        $categoria = Categoria::query()->inRandomOrder()->first();

        if (!$categoria) {
            $categoriaName = $this->faker->randomElement(PatrimonioCatalog::categoryNames());
            $categoria = Categoria::factory()->fromCatalog($categoriaName)->create();
        }

        $marcas = array_keys(PatrimonioCatalog::marcas($categoria));

        return [
            'categoria_id' => $categoria->id,
            'name' => $this->faker->randomElement($marcas ?: [$this->faker->company()]),
            'status' => $this->faker->randomElement(['Active', 'Block']),
        ];
    }
}
