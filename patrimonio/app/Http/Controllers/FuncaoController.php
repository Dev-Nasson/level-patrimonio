<?php

namespace App\Http\Controllers;

use App\Models\Funcao;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class FuncaoController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('permission:funcao.view')->only(['index', 'show']);
        $this->middleware('permission:funcao.create')->only(['store', 'create']);
        $this->middleware('permission:funcao.edit')->only(['update', 'edit']);
        $this->middleware('permission:funcao.delete')->only(['destroy']);
    }
public function index(Request $request)
    {
        $funcaos = Funcao::orderBy('created_at', 'desc')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'funcaos' => $funcaos,
            ]);
        }

        return view('pages.funcao.index', compact('funcaos'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'status'    => 'required|string',
        ]);

        $funcao = Funcao::create($validated);

        return response()->json([
            'message' => 'Função criada com sucesso!',
            'data'    => $funcao,
        ], 201);
    }

    public function update(Request $request, Funcao $funcao): JsonResponse
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'descricao' => 'nullable|string|max:255',
            'status'    => 'required|string',
        ]);

        $funcao->update($validated);

        return response()->json([
            'message' => 'Função atualizada com sucesso!',
            'data'    => $funcao,
        ]);
    }

    public function destroy(Funcao $funcao): JsonResponse
    {
        $funcao->delete();

        return response()->json([
            'message' => 'Função eliminada com sucesso!',
        ]);
    }
}
