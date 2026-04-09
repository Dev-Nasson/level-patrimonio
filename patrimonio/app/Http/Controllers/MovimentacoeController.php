<?php

namespace App\Http\Controllers;

use App\Models\Movimentacoe;
use App\Models\Ativo;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MovimentacoeController extends Controller
{
    
    public function __construct()
    {
        $this->middleware('permission:movimentacao.view')->only(['index', 'show']);
        $this->middleware('permission:movimentacao.create')->only(['store', 'create']);
        $this->middleware('permission:movimentacao.edit')->only(['update', 'edit']);
        $this->middleware('permission:movimentacao.delete')->only(['destroy']);
    }
public function index(Request $request)
    {
        $movimentacoes = Movimentacoe::with(['ativo', 'areaOrigem', 'areaDestino'])
            ->orderBy('created_at', 'desc')
            ->get();

        $ativos = Ativo::select('id', 'etiqueta', 'descricao')
            ->orderBy('created_at', 'desc')
            ->get();

        $areas = Area::select('id', 'name')
            ->orderBy('name')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'movimentacoes' => $movimentacoes,
                'ativos'        => $ativos,
                'areas'         => $areas,
            ]);
        }

        return view('pages.movimentacao.index', compact('ativos', 'areas'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ativo_id'          => 'required|integer|exists:ativos,id',
            'area_origen_id'    => 'nullable|integer|exists:areas,id',
            'area_destino_id'   => 'nullable|integer|exists:areas,id',
            'data_movimentacao' => 'required|string|max:255',
            'motivo'            => 'nullable|string',
            'status'            => 'required|string|in:Active,Block',
        ]);

        $mov = Movimentacoe::create($validated);
        $mov->load(['ativo', 'areaOrigem', 'areaDestino']);

        return response()->json([
            'message' => 'Movimentação criada com sucesso!',
            'data'    => $mov
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $mov = Movimentacoe::with(['ativo', 'areaOrigem', 'areaDestino'])->findOrFail($id);
        return response()->json(['data' => $mov]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $mov = Movimentacoe::findOrFail($id);

        $validated = $request->validate([
            'ativo_id'          => 'required|integer|exists:ativos,id',
            'area_origen_id'    => 'nullable|integer|exists:areas,id',
            'area_destino_id'   => 'nullable|integer|exists:areas,id',
            'data_movimentacao' => 'required|string|max:255',
            'motivo'            => 'nullable|string',
            'status'            => 'required|string|in:Active,Block',
        ]);

        $mov->update($validated);
        $mov->refresh()->load(['ativo', 'areaOrigem', 'areaDestino']);

        return response()->json([
            'message' => 'Movimentação atualizada com sucesso!',
            'data'    => $mov
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $mov = Movimentacoe::findOrFail($id);
        $mov->delete();

        return response()->json([
            'message' => 'Movimentação eliminada com sucesso'
        ]);
    }
}
