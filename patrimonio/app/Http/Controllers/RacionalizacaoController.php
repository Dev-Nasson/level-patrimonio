<?php

namespace App\Http\Controllers;

use App\Models\Racionalizacao;
use App\Models\Ativo;
use App\Models\Area;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class RacionalizacaoController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:racionalizacao.view')->only(['index', 'show']);
        $this->middleware('permission:racionalizacao.create')->only(['store', 'create']);
        $this->middleware('permission:racionalizacao.edit')->only(['update', 'edit']);
        $this->middleware('permission:racionalizacao.delete')->only(['destroy']);
    }
public function index(Request $request)
    {
        $racionalizacoes = Racionalizacao::with(['ativo', 'area'])
            ->orderBy('created_at', 'desc')
            ->get();

        $ativos = Ativo::select('id', 'etiqueta', 'descricao')
            ->orderBy('created_at', 'desc')
            ->get();

        $areas = Area::select('id', 'name')
            ->orderBy('created_at', 'desc')
            ->get();

        // ✅ Cards (contagem por estado)
        $stats = [
            'pendentes'  => $racionalizacoes->where('estado', 'Pendente')->count(),
            'aprovadas'  => $racionalizacoes->where('estado', 'Aprovada')->count(),
            'rejeitadas' => $racionalizacoes->where('estado', 'Rejeitada')->count(),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'racionalizacoes' => $racionalizacoes,
                'ativos' => $ativos,
                'areas' => $areas,
                'stats' => $stats,
            ]);
        }

        return view('pages.racionalizacao.index', compact('ativos', 'areas'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ativo_id'  => 'required|integer|exists:ativos,id',
            'area_id'   => 'required|integer|exists:areas,id',
            'codigo'    => 'required|string|max:255',
            'origem'    => 'required|string|max:255',
            'proposta'  => 'required|string|max:255',
            'motivo'    => 'required|string|max:2000',
            'estado'    => 'required|string|in:Pendente,Aprovada,Rejeitada',
        ]);

        $raci = Racionalizacao::create($validated);
        $raci->load(['ativo', 'area']);

        return response()->json([
            'message' => 'Racionalização criada com sucesso!',
            'data' => $raci
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $raci = Racionalizacao::with(['ativo', 'area'])->findOrFail($id);
        return response()->json(['data' => $raci]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $raci = Racionalizacao::findOrFail($id);
        $validated = $request->validate([
            'ativo_id'  => 'required|integer|exists:ativos,id',
            'area_id'   => 'required|integer|exists:areas,id',
            'codigo'    => 'required|string|max:255',
            'origem'    => 'required|string|max:255',
            'proposta'  => 'required|string|max:255',
            'motivo'    => 'required|string|max:2000',
            'estado'    => 'required|string|in:Pendente,Aprovada,Rejeitada',
        ]);

        $raci->update($validated);
        $raci->refresh()->load(['ativo', 'area']);

        return response()->json([
            'message' => 'Racionalização atualizada com sucesso!',
            'data' => $raci
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $raci = Racionalizacao::findOrFail($id);
        $raci->delete();

        return response()->json([
            'message' => 'Racionalização eliminada com sucesso'
        ]);
    }
}
