<?php

namespace App\Http\Controllers;

use App\Models\Racionalizacao;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class RacionalizacaoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:racionalizacao.view')
            ->only(['index', 'show']);

        $this->middleware('permission:racionalizacao.create')
            ->only(['store', 'create']);

        $this->middleware('permission:racionalizacao.edit')
            ->only(['update', 'edit']);

        $this->middleware('permission:racionalizacao.delete')
            ->only(['destroy']);
    }

    public function index(Request $request)
    {
        $racionalizacoes = Racionalizacao::with(['ativo', 'area'])
            ->orderByDesc('id')
            ->get();

        $stats = [
            'pendentes' => $racionalizacoes
                ->where('estado', 'Pendente')
                ->count(),

            'aprovadas' => $racionalizacoes
                ->where('estado', 'Aprovada')
                ->count(),

            'rejeitadas' => $racionalizacoes
                ->where('estado', 'Rejeitada')
                ->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'racionalizacoes' => $racionalizacoes,
                'stats' => $stats,
            ]);
        }

        return view('pages.racionalizacao.index');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ativo_id' => ['required', 'integer', Rule::exists('ativos', 'id')->whereNull('deleted_at')],
            'area_id' => ['required', 'integer', Rule::exists('areas', 'id')->whereNull('deleted_at')],
            'proposta' => 'required|string|max:255',
            'motivo' => 'required|string|max:2000',
            'estado' => 'required|string|in:Pendente,Aprovada,Rejeitada',
        ]);

        $racionalizacao = Racionalizacao::create($validated);

        $racionalizacao->load(['ativo', 'area']);

        return response()->json([
            'message' => 'Racionalização criada com sucesso!',
            'data' => $racionalizacao,
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $racionalizacao = Racionalizacao::with(['ativo', 'area'])
            ->findOrFail($id);

        return response()->json([
            'data' => $racionalizacao,
        ]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $racionalizacao = Racionalizacao::findOrFail($id);

        $validated = $request->validate([
            'ativo_id' => ['required', 'integer', Rule::exists('ativos', 'id')->whereNull('deleted_at')],
            'area_id' => ['required', 'integer', Rule::exists('areas', 'id')->whereNull('deleted_at')],
            'proposta' => 'required|string|max:255',
            'motivo' => 'required|string|max:2000',
            'estado' => 'required|string|in:Pendente,Aprovada,Rejeitada',
        ]);

        $racionalizacao->update($validated);

        $racionalizacao->refresh()->load(['ativo', 'area']);

        return response()->json([
            'message' => 'Racionalização atualizada com sucesso!',
            'data' => $racionalizacao,
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $racionalizacao = Racionalizacao::findOrFail($id);

        $racionalizacao->delete();

        return response()->json([
            'message' => 'Racionalização eliminada com sucesso!',
        ]);
    }
}
