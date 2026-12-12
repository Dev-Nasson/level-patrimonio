<?php

namespace Tests\Feature;

use App\Models\Ativo;
use App\Models\Compra;
use App\Models\DetalheCompra;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatrimonioSoftDeletesTest extends TestCase
{
    use RefreshDatabase;

    public function test_patrimonio_records_are_archived_without_being_removed_from_the_database(): void
    {
        $ativo = Ativo::factory()->create();
        $categoria = $ativo->categoria;
        $subcategoria = $ativo->subcategoria;
        $marca = $ativo->marca;
        $modelo = $ativo->modelo;
        $fornecedor = $ativo->fornecedor;

        $compra = Compra::factory()->create([
            'fornecedor_id' => $fornecedor->id,
        ]);

        $detalhe = DetalheCompra::create([
            'compra_id' => $compra->id,
            'ativo_id' => $ativo->id,
            'descricao' => $ativo->descricao,
            'quantidade' => 1,
            'preco_unitario' => 100,
            'total' => 100,
        ]);

        $ativo->delete();
        $categoria->delete();
        $subcategoria->delete();
        $marca->delete();
        $modelo->delete();
        $fornecedor->delete();
        $compra->delete();

        foreach ([$ativo, $categoria, $subcategoria, $marca, $modelo, $fornecedor, $compra] as $record) {
            $this->assertSoftDeleted($record);
            $this->assertNull($record->newQuery()->find($record->getKey()));
            $this->assertNotNull($record->newQuery()->withTrashed()->find($record->getKey()));
        }

        $this->assertTrue($detalhe->fresh()->ativo->trashed());
        $this->assertTrue($detalhe->fresh()->compra->trashed());
        $this->assertTrue(Compra::withTrashed()->findOrFail($compra->id)->fornecedor->trashed());

        $ativoHistorico = Ativo::withTrashed()->findOrFail($ativo->id);
        $this->assertTrue($ativoHistorico->categoria->trashed());
        $this->assertTrue($ativoHistorico->subcategoria->trashed());
        $this->assertTrue($ativoHistorico->marca->trashed());
        $this->assertTrue($ativoHistorico->modelo->trashed());
        $this->assertTrue($ativoHistorico->fornecedor->trashed());
    }
}
