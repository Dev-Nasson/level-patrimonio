<?php

namespace App\Http\Controllers;

use App\Models\Ativo;
use App\Models\Programa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class HistoricoController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:historico.view')->only(['index', 'show']);
        $this->middleware('permission:historico.create')->only(['store', 'create']);
        $this->middleware('permission:historico.edit')->only(['update', 'edit']);
        $this->middleware('permission:historico.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $historicos = Programa::with([
                'ativo:id,etiqueta,descricao,arquivo_fotografico',
                'area:id,name',
                'tecnico:id,name',
            ])
            ->where('status', 'Concluida')
            ->latest('data_conclusao')
            ->latest()
            ->get();

        $ativos = Ativo::select('id', 'etiqueta', 'descricao', 'arquivo_fotografico')->latest()->get();
        $users = User::select('id', 'name')->latest()->get();

        $stats = [
            'total_manutencoes' => $historicos->count(),
            'preventivas' => $historicos->where('tipo_manutencao', 'Preventiva')->count(),
            'corretivas' => $historicos->where('tipo_manutencao', 'Corretiva')->count(),
            'custos_totais' => (float) $historicos->sum(fn ($historico) => (float) ($historico->custo ?? 0)),
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'historicos' => $historicos,
                'ativos' => $ativos,
                'users' => $users,
                'stats' => $stats,
            ]);
        }

        return view('pages.manutencao.historico.index');
    }

    public function show($id): JsonResponse
    {
        $historico = Programa::with([
            'ativo:id,etiqueta,descricao,arquivo_fotografico',
            'area:id,name',
            'tecnico:id,name',
        ])
            ->where('status', 'Concluida')
            ->findOrFail($id);

        return response()->json([
            'data' => $historico,
        ]);
    }
}
