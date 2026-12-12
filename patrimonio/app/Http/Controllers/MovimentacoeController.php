<?php

namespace App\Http\Controllers;

use App\Models\Movimentacoe;
use App\Models\Ativo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class MovimentacoeController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:movimentacao.view')->only(['index', 'show']);
        $this->middleware('permission:movimentacao.create')->only(['store', 'create']);
        $this->middleware('permission:movimentacao.edit')->only(['update', 'edit']);
        $this->middleware('permission:movimentacao.delete')->only(['destroy']);
    }
    public function index(Request $request){
        $movimentacoes = Movimentacoe::with([
            'ativo',
            'areaOrigem.area:id,name',
            'areaOrigem.polo:id,name',
            'areaDestino.area:id,name',
            'areaDestino.polo:id,name',
            'responsavel',
        ])
            ->orderByDesc('id')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'movimentacoes' => $movimentacoes,
            ]);
        }

        return view('pages.movimentacao.index');
    }

    public function store(Request $request): JsonResponse{

        $validated = $request->validate([
            'ativo_id'          => ['required', 'integer', Rule::exists('ativos', 'id')->whereNull('deleted_at')],
            'user_id'           => 'nullable|integer|exists:users,id',
            'area_origen_id'    => ['nullable', 'integer', Rule::exists('area_as_polos', 'id')->whereNull('deleted_at')],
            'area_destino_id'   => ['nullable', 'integer', Rule::exists('area_as_polos', 'id')->whereNull('deleted_at')],
            'data_movimentacao' => 'required|string|max:255',
            'motivo'            => 'nullable|string',
            'status'            => 'required|string|in:Active,Block',
        ]);

        $ativo = Ativo::findOrFail($validated['ativo_id']);
        $validated['user_id'] = $validated['user_id'] ?? $ativo->user_id;
        $validated['area_origen_id'] = $validated['area_origen_id'] ?? $ativo->area_id;

        $mov = Movimentacoe::create($validated);
        $mov->load(['ativo', 'areaOrigem', 'areaDestino', 'responsavel']);

        return response()->json([
            'message' => 'Movimentação criada com sucesso!',
            'data'    => $mov
        ], 201);


    }



    public function show($id): JsonResponse
    {
        $mov = Movimentacoe::with(['ativo', 'areaOrigem', 'areaDestino', 'responsavel'])->findOrFail($id);
        return response()->json(['data' => $mov]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $mov = Movimentacoe::findOrFail($id);

        $validated = $request->validate([
            'ativo_id'          => ['required', 'integer', Rule::exists('ativos', 'id')->whereNull('deleted_at')],
            'user_id'           => 'required|integer|exists:users,id',
            'area_origen_id'    => ['nullable', 'integer', Rule::exists('area_as_polos', 'id')->whereNull('deleted_at')],
            'area_destino_id'   => ['nullable', 'integer', Rule::exists('area_as_polos', 'id')->whereNull('deleted_at')],
            'data_movimentacao' => 'required|string|max:255',
            'motivo'            => 'nullable|string',
            'status'            => 'required|string|in:Active,Block',
        ]);

        $mov->update($validated);
        $mov->refresh()->load(['ativo', 'areaOrigem', 'areaDestino', 'responsavel']);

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
