<?php

namespace App\Http\Controllers;

use App\Models\Ativo;
use App\Models\Categoria;
use App\Models\Historico;
use App\Models\Programa;
use App\Models\Rentabilizacao;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    
    public function index() {

        $inicioAno = now()->startOfYear();
        $hoje = now()->startOfDay();

        $totalAtivos = Ativo::count();
        $novosEsteMes = Ativo::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $registosAno = Ativo::whereBetween('created_at', [$inicioAno, now()])->count();
        $metaAnual = max($totalAtivos, 20);
        $progressoMeta = min(($registosAno / max($metaAnual, 1)) * 100, 100);

        $valorPatrimonial = (float) Ativo::sum(DB::raw('COALESCE(valor_atual, valor_aquisicao)'));
        $valorAquisicao = (float) Ativo::sum('valor_aquisicao');
        $percentualValorizado = $valorAquisicao > 0
            ? (($valorPatrimonial - $valorAquisicao) / $valorAquisicao) * 100
            : 0;

        $manutencoesPendentes = Programa::whereIn('status', ['Pendente', 'Em Andamento', 'Vencida'])->count();
        $manutencoesUrgentes = Programa::whereIn('status', ['Vencida'])->count()
            + Ativo::whereNotNull('proxima_manutencao')->whereDate('proxima_manutencao', '<=', $hoje)->count();

        $alertasCriticos = Programa::where('prioridade', 'Alta')
            ->whereIn('status', ['Pendente', 'Em Andamento', 'Vencida'])
            ->count()
            + Ativo::where('estado', 'Inativo')->count();

        $categoriasDistribuicao = Categoria::query()
            ->withCount('ativos')
            ->having('ativos_count', '>', 0)
            ->orderByDesc('ativos_count')
            ->take(5)
            ->get()
            ->map(function ($categoria) use ($totalAtivos) {
                $percentual = $totalAtivos > 0 ? round(($categoria->ativos_count / $totalAtivos) * 100) : 0;

                return [
                    'name' => $categoria->name,
                    'total' => $categoria->ativos_count,
                    'percentual' => $percentual,
                ];
            })
            ->values();

            // $categoriasDistribuicao = Categoria::query()
            //     ->withCount('ativos')
            //     ->orderByDesc('ativos_count')
            //     ->get()
            //     ->map(function ($categoria) use ($totalAtivos) {
            //         $percentual = $totalAtivos > 0 ? round(($categoria->ativos_count / $totalAtivos) * 100) : 0;
            //         return [
            //             'name' => $categoria->name,
            //             'total' => $categoria->ativos_count,
            //             'percentual' => $percentual,
            //         ];
            //     })
            //     ->filter(fn($item) => $item['total'] > 0)
            //     ->values();

        $ultimosAtivos = Ativo::with(['categoria', 'area'])
            ->latest()
            ->take(5)
            ->get();

        $alertasLista = Programa::with('ativo')
            ->whereIn('status', ['Pendente', 'Em Andamento', 'Vencida'])
            ->orderByRaw("CASE prioridade WHEN 'Alta' THEN 1 WHEN 'Media' THEN 2 ELSE 3 END")
            ->orderBy('data_programada')
            ->take(3)
            ->get();

        $ultimasManutencoes = Programa::with('ativo')
            ->latest()
            ->take(3)
            ->get();

        $meses = collect(range(5, 0))->map(fn($i) => now()->subMonths($i)->startOfMonth())
            ->push(now()->startOfMonth())
            ->values();

        $historicosPorMes = Historico::selectRaw("DATE_FORMAT(data_conclusao, '%Y-%m') as periodo, SUM(custo) as total")
            ->whereDate('data_conclusao', '>=', $meses->first())
            ->groupBy('periodo')
            ->pluck('total', 'periodo');

        $custosManutencao = [
            'labels' => $meses->map(fn(Carbon $mes) => $mes->translatedFormat('M'))->values(),
            'series' => $meses->map(fn(Carbon $mes) => (float) ($historicosPorMes[$mes->format('Y-m')] ?? 0))->values(),
        ];

        $rentabilizacaoCategoria = Categoria::query()
            ->leftJoin('ativos', 'ativos.categoria_id', '=', 'categorias.id')
            ->leftJoin('rentabilizacaos', 'rentabilizacaos.ativo_id', '=', 'ativos.id')
            ->groupBy('categorias.id', 'categorias.name')
            ->selectRaw('categorias.name as categoria')
            ->selectRaw('COALESCE(SUM(CAST(rentabilizacaos.receita_estimada AS DECIMAL(15,2))), 0) as receita')
            ->selectRaw('COALESCE(SUM(CAST(rentabilizacaos.custos_associados AS DECIMAL(15,2))), 0) as custo')
            ->orderByDesc('receita')
            ->take(5)
            ->get();

        $melhorCategoria = $rentabilizacaoCategoria
            ->sortByDesc(fn($item) => ((float) $item->receita - (float) $item->custo))
            ->first();

        $maiorMargem = $rentabilizacaoCategoria
            ->map(fn($item) => (float) $item->receita - (float) $item->custo)
            ->max() ?? 0;

        $ativosCategoriaLabels = $categoriasDistribuicao->pluck('name')->values();
        $ativosCategoriaSeries = $categoriasDistribuicao->pluck('total')->map(fn($total) => (int) $total)->values();

        $custosLabels = collect($custosManutencao['labels'])->values();
        $custosSeries = collect($custosManutencao['series'])->map(fn($total) => (float) $total)->values();
        $custoAtual = (float) ($custosSeries->last() ?? 0);
        $custoAnterior = (float) ($custosSeries->slice(-2, 1)->first() ?? 0);
        $variacaoCustosPercentual = $custoAnterior > 0
            ? (($custoAtual - $custoAnterior) / $custoAnterior) * 100
            : ($custoAtual > 0 ? 100 : 0);

        $rentCategorias = $rentabilizacaoCategoria->pluck('categoria')->map(fn($categoria) => $categoria ?: 'Sem categoria')->values();
        $rentReceita = $rentabilizacaoCategoria->pluck('receita')->map(fn($valor) => (float) $valor)->values();
        $rentCusto = $rentabilizacaoCategoria->pluck('custo')->map(fn($valor) => (float) $valor)->values();
        $rentTotalReceita = (float) $rentReceita->sum();
        $rentTotalCusto = (float) $rentCusto->sum();
        $roiRentabilizacao = $rentTotalCusto > 0
            ? (($rentTotalReceita - $rentTotalCusto) / $rentTotalCusto) * 100
            : ($rentTotalReceita > 0 ? 100 : 0);

        return view('dashboard.index', [

            'totalAtivos' => $totalAtivos,
            'novosEsteMes' => $novosEsteMes,
            'registosAno' => $registosAno,
            'progressoMeta' => $progressoMeta,
            'valorPatrimonial' => $valorPatrimonial,
            'percentualValorizado' => $percentualValorizado,
            'manutencoesPendentes' => $manutencoesPendentes,
            'manutencoesUrgentes' => $manutencoesUrgentes,
            'alertasCriticos' => $alertasCriticos,
            'categoriasDistribuicao' => $categoriasDistribuicao,
            'ultimosAtivos' => $ultimosAtivos,
            'alertasLista' => $alertasLista,
            'ultimasManutencoes' => $ultimasManutencoes,
            'custosManutencao' => $custosManutencao,
            'rentabilizacaoCategoria' => $rentabilizacaoCategoria,
            'melhorCategoria' => $melhorCategoria,
            'maiorMargem' => $maiorMargem,
            'ativosCategoriaLabels' => $ativosCategoriaLabels,
            'ativosCategoriaSeries' => $ativosCategoriaSeries,
            'custosLabels' => $custosLabels,
            'custosSeries' => $custosSeries,
            'variacaoCustosPercentual' => $variacaoCustosPercentual,
            'rentCategorias' => $rentCategorias,
            'rentReceita' => $rentReceita,
            'rentCusto' => $rentCusto,
            'roiRentabilizacao' => $roiRentabilizacao,

        ]);
    }
}
