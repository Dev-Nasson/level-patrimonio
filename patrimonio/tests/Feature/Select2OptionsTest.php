<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Select2OptionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_ten_items_but_searches_the_whole_table(): void
    {
        $this->withoutMiddleware();

        foreach (range(1, 15) as $number) {
            Categoria::create([
                'name' => sprintf('Categoria %02d', $number),
                'status' => 'Active',
            ]);
        }

        $target = Categoria::create([
            'name' => 'ZZZ Registo Especial',
            'status' => 'Active',
        ]);

        $this->getJson('/select2/categorias')
            ->assertOk()
            ->assertJsonCount(10, 'results')
            ->assertJsonPath('pagination.more', false)
            ->assertJsonMissing(['id' => $target->id]);

        $this->getJson('/select2/categorias?q=Registo%20Especial')
            ->assertOk()
            ->assertJsonCount(1, 'results')
            ->assertJsonPath('results.0.id', $target->id)
            ->assertJsonPath('results.0.text', 'ZZZ Registo Especial');
    }

    public function test_dependent_search_only_returns_records_from_the_selected_parent(): void
    {
        $this->withoutMiddleware();

        $selectedCategory = Categoria::create(['name' => 'Informática', 'status' => 'Active']);
        $otherCategory = Categoria::create(['name' => 'Mobiliário', 'status' => 'Active']);

        $expected = Subcategoria::create([
            'categoria_id' => $selectedCategory->id,
            'name' => 'Servidor Especial',
            'status' => 'Active',
        ]);

        Subcategoria::create([
            'categoria_id' => $otherCategory->id,
            'name' => 'Servidor Especial de Outro Grupo',
            'status' => 'Active',
        ]);

        $this->getJson("/select2/subcategorias?categoria_id={$selectedCategory->id}&q=Servidor")
            ->assertOk()
            ->assertJsonCount(1, 'results')
            ->assertJsonPath('results.0.id', $expected->id);
    }

    public function test_asset_create_and_edit_forms_use_remote_dependent_selects(): void
    {
        $this->actingAs(User::factory()->create())->withoutMiddleware();

        $this->get('/ativos/create')
            ->assertOk()
            ->assertSee('data-select2-resource="categorias"', false)
            ->assertSee('data-select2-resource="subcategorias"', false)
            ->assertSee('data-select2-resource="areas-polo"', false)
            ->assertSee('data-select2-resource="fornecedores"', false)
            ->assertSee('data-depends-on="#categoria_id"', false)
            ->assertSee('data-depends-on="#marca_id"', false);

        $editTemplate = file_get_contents(resource_path('views/pages/inventario/edit.blade.php'));

        $this->assertStringContainsString('data-select2-resource="categorias"', $editTemplate);
        $this->assertStringContainsString('value="{{ $ativo->categoria_id }}" selected', $editTemplate);
        $this->assertStringContainsString('value="{{ $ativo->modelo_id }}" selected', $editTemplate);
    }
}
