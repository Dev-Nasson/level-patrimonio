<?php

namespace App\Http\Controllers;

use App\Models\Inventario;
use App\Models\Categoria;
use App\Models\Subcategoria;
use App\Models\Marca;
use App\Models\Modelo;
use App\Models\User;
use App\Models\Area;
use App\Models\Ativo;
use App\Models\Fornecedore;

use Illuminate\Http\Request;

class InventarioController extends Controller
{
    public function index()
    {
        return view('pages.inventario.index');
    }

    public function create()
    {
        // Carregar dados iniciais para os selects principais
        $categorias = Categoria::all();
        $marcas = Marca::all();
        $responsaveis = User::all();
        $areas = Area::all();
        $fornecedores = Fornecedore::all();

        return view('pages.inventario.create', compact('categorias', 'marcas', 'responsaveis','areas', 'fornecedores'));
    }



    /**
     * Store via AJAX
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'etiqueta' => 'required|string|max:255|unique:ativos',
                'descricao' => 'required|string|max:255',
                'categoria_id' => 'required|exists:categorias,id',
                'subcategoria_id' => 'nullable|exists:subcategorias,id',
                'marca_id' => 'required|exists:marcas,id',
                'modelo_id' => 'required|exists:modelos,id',
                'user_id' => 'required|exists:responsaveis,id',
                'area' => 'required|string|max:255',
                'fornecedores' => 'nullable|string',
                'valor_aquisicao' => 'required|numeric',
                'vida_util' => 'nullable|string',
                'estado' => 'nullable|string',
                'intervalo_manutencao' => 'nullable|integer',
                'intervalo_tipo' => 'nullable|string',
                'proxima_manutencao' => 'nullable|date',
                'manutencao_racionalizavel' => 'boolean',
                'observacoes' => 'nullable|string',
            ]);

            $ativo = Inventario::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Activo cadastrado com sucesso!',
                'data' => $ativo
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro de validação',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao cadastrar: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show(Inventario $inventario)
    {
        //
    }

    public function edit(Inventario $inventario)
    {
        //
    }

    public function update(Request $request, Inventario $inventario)
    {
        //
    }

    public function destroy(Inventario $inventario)
    {
        //
    }
}
