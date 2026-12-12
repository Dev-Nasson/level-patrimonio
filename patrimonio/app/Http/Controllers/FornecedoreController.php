<?php

namespace App\Http\Controllers;

use App\Models\Fornecedore;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FornecedoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:fornecedor.view')->only(['index', 'show']);
        $this->middleware('permission:fornecedor.create')->only(['store', 'create']);
        $this->middleware('permission:fornecedor.edit')->only(['update', 'edit']);
        $this->middleware('permission:fornecedor.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $fornecedores = Fornecedore::orderBy('created_at', 'desc')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'fornecedores' => $fornecedores,
            ]);
        }

        return view('pages.fornecedor.index');
    }

    public function show($id): JsonResponse
    {
        $fornecedor = Fornecedore::findOrFail($id);

        return response()->json([
            'data' => $fornecedor,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nome'        => 'required|string|max:255',
            'contacto'    => 'required|string',
            'email'       => 'required|string|email',
            'endereco'    => 'required|string',
            'ponto_focal' => 'required|string',
            'status'      => 'required|string|in:Active,Block',
        ]);

        $fornecedor = Fornecedore::create($validated);

        return response()->json([
            'message' => 'Fornecedor criado com sucesso!',
            'data'    => $fornecedor
        ], 201);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $fornecedor = Fornecedore::findOrFail($id);

        $validated = $request->validate([
            'nome'        => 'required|string|max:255',
            'contacto'    => 'required|string',
            'email'       => 'required|string|email',
            'endereco'    => 'required|string',
            'ponto_focal' => 'required|string',
            'status'      => 'required|string|in:Active,Block',
        ]);

        $fornecedor->update($validated);

        return response()->json([
            'message' => 'Fornecedor atualizado com sucesso!',
            'data'    => $fornecedor->fresh()
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $fornecedor = Fornecedore::findOrFail($id);
        $fornecedor->delete();

        return response()->json([
            'message' => 'Fornecedor eliminado com sucesso'
        ]);
    }
}
