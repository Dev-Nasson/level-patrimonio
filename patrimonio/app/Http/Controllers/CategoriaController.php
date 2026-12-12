<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Support\AtivoProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoriaController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:categoria.view')->only(['index', 'show']);
        $this->middleware('permission:categoria.create')->only(['store', 'create']);
        $this->middleware('permission:categoria.edit')->only(['update', 'edit']);
        $this->middleware('permission:categoria.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $categorias = Categoria::latest()->get();

        if ($request->expectsJson()) {
            return response()->json($categorias);
        }

        return view('pages.categoria.index', compact('categorias'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categorias', 'name')->withoutTrashed()],
            'status' => ['required', 'string'],
        ]);

        $categoria = Categoria::create($validated);

        return response()->json([
            'message' => 'Categoria criada com sucesso!',
            'data' => $this->serializeCategoria($categoria),
        ], 201);
    }

    public function show(Categoria $categoria)
    {
        return view('pages.categoria.show', compact('categoria'));
    }

    public function edit(Categoria $categoria)
    {
        //
    }

    public function update(Request $request, Categoria $categoria): JsonResponse {
        
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categorias', 'name')->withoutTrashed()->ignore($categoria->id)],
            'status' => ['required', 'string'],
        ]);

        $categoria->update($validated);

        return response()->json([
            'message' => 'Categoria atualizada com sucesso!',
            'data' => $this->serializeCategoria($categoria),
        ]);
    }

    public function destroy(Categoria $categoria): JsonResponse
    {
        $categoria->delete();

        return response()->json([
            'message' => 'Categoria eliminada com sucesso',
        ]);
    }

    private function serializeCategoria(Categoria $categoria): array
    {
        return $categoria->toArray() + [
            'profile_key' => AtivoProfile::profileKeyForCategoria($categoria),
        ];
    }
}
