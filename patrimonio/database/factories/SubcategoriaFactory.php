<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Support\PatrimonioCatalog;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubcategoriaFactory extends Factory
{
    protected $model = Subcategoria::class;

    public function definition(): array
    {
        $categoria = Categoria::query()->inRandomOrder()->first();

        if (!$categoria) {
            $categoriaName = $this->faker->randomElement(PatrimonioCatalog::categoryNames());
            $categoria = Categoria::factory()->fromCatalog($categoriaName)->create();
        }

        $subcategorias = PatrimonioCatalog::subcategorias($categoria);

        return [
            'categoria_id' => $categoria->id,
            'name' => $this->faker->randomElement($subcategorias ?: [$this->faker->words(2, true)]),
            'status' => $this->faker->randomElement(['Active', 'Block']),
        ];
    }
}
