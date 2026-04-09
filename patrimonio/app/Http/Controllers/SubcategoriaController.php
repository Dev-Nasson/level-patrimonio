<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Subcategoria;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SubcategoriaController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:subcategoria.view')->only(['index', 'show']);
        $this->middleware('permission:subcategoria.create')->only(['store', 'create']);
        $this->middleware('permission:subcategoria.edit')->only(['update', 'edit']);
        $this->middleware('permission:subcategoria.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $subcategorias = Subcategoria::with('categoria')->orderBy('name')->get();
        $categorias = Categoria::where('status', 'Active')->orderBy('name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'subcategorias' => $subcategorias,
                'categorias' => $categorias,
            ]);
        }

        return view('pages.subcategoria.index', compact('subcategorias', 'categorias'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subcategorias', 'name')->where(fn ($query) => $query->where('categoria_id', $request->categoria_id)),
            ],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'status' => ['required', 'string'],
        ]);

        $subcategoria = Subcategoria::create($validated);

        return response()->json([
            'message' => 'Subcategoria criada com sucesso!',
            'data' => $subcategoria,
        ], 201);
    }

    public function show($categoria_id)
    {
        $subcategorias = Subcategoria::where('categoria_id', $categoria_id)
            ->where('status', 'Active')
            ->orderBy('name')
            ->get();

        return response()->json($subcategorias);
    }

    public function edit(Subcategoria $categoria)
    {
        //
    }

    public function update(Request $request, Subcategoria $subcategoria): JsonResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('subcategorias', 'name')
                    ->where(fn ($query) => $query->where('categoria_id', $request->categoria_id))
                    ->ignore($subcategoria->id),
            ],
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'status' => ['required', 'string', 'in:Active,Block'],
        ]);

        $subcategoria->update($validated);

        return response()->json([
            'message' => 'Subcategoria atualizada com sucesso',
            'data' => $subcategoria,
        ]);
    }

    public function destroy(Subcategoria $subcategoria)
    {
        $subcategoria->delete();

        return response()->json([
            'message' => 'Subcategoria eliminada com sucesso',
        ]);
    }
}
