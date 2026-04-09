<?php

namespace App\Http\Controllers;

use App\Models\Programa;
use App\Models\Ativo;
use App\Models\Area;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProgramaController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:programa.view')->only(['index', 'show']);
        $this->middleware('permission:programa.create')->only(['store', 'create']);
        $this->middleware('permission:programa.edit')->only(['update', 'edit']);
        $this->middleware('permission:programa.delete')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $programas = Programa::with([
            'ativo:id,etiqueta,descricao,arquivo_fotografico',
            'area:id,name',
            'tecnico:id,name'
        ])
            ->orderBy('created_at', 'desc')
            ->get();

        $ativos = Ativo::select('id', 'etiqueta', 'descricao', 'arquivo_fotografico')
            ->orderBy('created_at', 'desc')
            ->get();

        $areas = Area::select('id', 'name')
            ->orderBy('created_at', 'desc')
            ->get();

        $users = User::select('id', 'name')
            ->orderBy('created_at', 'desc')
            ->get();

        $hoje = now()->toDateString();

        $total = $programas->count();
        $pendentes = $programas->where('status', 'Pendente')->count();
        $emAndamento = $programas->where('status', 'Em Andamento')->count();
        $concluidas = $programas->where('status', 'Concluida')->count();

        $vencidas = $programas->filter(function ($p) use ($hoje) {
            return $p->status === 'Vencida' || ($p->status !== 'Concluida' && $p->data_programada < $hoje);
        })->count();

        $stats = [
            'total_programadas' => $total,
            'pendentes' => $pendentes,
            'em_andamento' => $emAndamento,
            'concluidas' => $concluidas,
            'vencidas' => $vencidas,
        ];

        if ($request->expectsJson()) {
            return response()->json([
                'programas' => $programas,
                'ativos' => $ativos,
                'areas' => $areas,
                'users' => $users,
                'stats' => $stats,
            ]);
        }

        return view('pages.manutencao.programa.index');
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ativo_id' => 'required|integer|exists:ativos,id',
            'area_id' => 'required|integer|exists:areas,id',
            'user_id' => 'required|integer|exists:users,id',
            'tipo_manutencao' => 'required|string|max:255',
            'prioridade' => 'required|in:Baixa,Media,Alta',
            'data_programada' => 'required|date',
            'data_proxima' => 'nullable|date',
            'data_conclusao' => 'nullable|date',
            'custo' => 'nullable|numeric|min:0',
            'frequencia' => 'nullable|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Pendente,Em Andamento,Concluida,Vencida',
        ]);

        $programa = Programa::create($validated);
        $programa->load([
            'ativo:id,etiqueta,descricao,arquivo_fotografico',
            'area:id,name',
            'tecnico:id,name'
        ]);

        return response()->json([
            'message' => 'Programa criado com sucesso!',
            'data' => $programa
        ], 201);
    }

    public function show($id): JsonResponse
    {
        $programa = Programa::with([
            'ativo:id,etiqueta,descricao,arquivo_fotografico',
            'area:id,name',
            'tecnico:id,name'
        ])->findOrFail($id);

        return response()->json(['data' => $programa]);
    }

    public function update(Request $request, $id): JsonResponse
    {
        $programa = Programa::findOrFail($id);

        $validated = $request->validate([
            'ativo_id' => 'required|integer|exists:ativos,id',
            'area_id' => 'required|integer|exists:areas,id',
            'user_id' => 'required|integer|exists:users,id',
            'tipo_manutencao' => 'required|string|max:255',
            'prioridade' => 'required|in:Baixa,Media,Alta',
            'data_programada' => 'required|date',
            'data_proxima' => 'nullable|date',
            'data_conclusao' => 'nullable|date',
            'custo' => 'nullable|numeric|min:0',
            'frequencia' => 'nullable|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'required|in:Pendente,Em Andamento,Concluida,Vencida',
        ]);

        $programa->update($validated);
        $programa->refresh()->load([
            'ativo:id,etiqueta,descricao,arquivo_fotografico',
            'area:id,name',
            'tecnico:id,name'
        ]);

        return response()->json([
            'message' => 'Programa atualizado com sucesso!',
            'data' => $programa
        ]);
    }

    public function destroy($id): JsonResponse
    {
        $programa = Programa::findOrFail($id);
        $programa->delete();

        return response()->json([
            'message' => 'Programa eliminado com sucesso!'
        ]);
    }
}
