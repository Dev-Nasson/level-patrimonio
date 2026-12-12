<?php

namespace App\Http\Controllers;

use App\Models\Ativo;
use App\Models\Categoria;
use App\Models\Programa;
use App\Models\Rentabilizacao;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)

    {
        if (! $request->user()?->isAdministrator()) {
            return redirect()->route('profile.show');
        }

        $inicioAno = now()->startOfYear();
        $totalAtivos = Ativo::count();
        $novosEsteMes = Ativo::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        $registosAno = Ativo::whereBetween('created_at', [$inicioAno, now()])->count();
        $metaAnual = max($totalAtivos, 20);
        $progressoMeta = min(($registosAno / max($metaAnual, 1)) * 100, 100);

        $valorPatrimonial = (float) Ativo::sum(DB::raw('COALESCE(valor_atual, valor_aquisicao)'));
        $valorAquisicao = (float) Ativo::sum('valor_aquisicao');
        $percentualVariacaoPatrimonial = $valorAquisicao > 0
            ? (($valorPatrimonial - $valorAquisicao) / $valorAquisicao) * 100
            : 0;
        $percentualValorRemanescente = $valorAquisicao > 0
            ? min(max(($valorPatrimonial / $valorAquisicao) * 100, 0), 100)
            : 0;

        $programaStats = Programa::statistics();
        $totalProgramas = $programaStats['total_programadas'];
        $manutencoesPendentes = $programaStats['pendentes'];
        $manutencoesEmAndamento = $programaStats['em_andamento'];
        $manutencoesConcluidas = $programaStats['concluidas'];
        $manutencoesVencidas = $programaStats['vencidas'];
        $percentualExecucaoManutencao = $totalProgramas > 0
            ? ($manutencoesConcluidas / $totalProgramas) * 100
            : 0;
        $percentualManutencoesVencidas = $totalProgramas > 0
            ? ($manutencoesVencidas / $totalProgramas) * 100
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Activos por categoria
        |--------------------------------------------------------------------------
        |
        | O donut mostra as 5 categorias com mais ativos e agrega as restantes em
        | "Outras categorias". Assim, a soma das séries do gráfico continua a ser
        | exatamente igual ao total de activos e os percentuais da legenda ficam
        | coerentes com os percentuais calculados pelo próprio gráfico.
        |
        */
        $todasCategoriasDistribuicao = Categoria::query()

            ->withCount('ativos')
            ->orderByDesc('ativos_count')
            ->get()
            ->filter(fn ($categoria) => $categoria->ativos_count > 0)
            ->values();

        $categoriasDistribuicao = $todasCategoriasDistribuicao
            ->take(5)
            ->map(function ($categoria) use ($totalAtivos) {
                return [
                    'name' => $categoria->name,
                    'total' => (int) $categoria->ativos_count,
                    'percentual' => $totalAtivos > 0
                        ? round(($categoria->ativos_count / $totalAtivos) * 100, 1)
                        : 0,
                ];
            })
            ->values();

        $totalOutrasCategorias = (int) $todasCategoriasDistribuicao
            ->skip(5)
            ->sum('ativos_count');

        if ($totalOutrasCategorias > 0) {
            $categoriasDistribuicao->push([
                'name' => 'Outras categorias',
                'total' => $totalOutrasCategorias,
                'percentual' => $totalAtivos > 0
                    ? round(($totalOutrasCategorias / $totalAtivos) * 100, 1)
                    : 0,
            ]);
        }

        $ultimosAtivos = Ativo::with(['categoria', 'area'])
            ->latest()
            ->take(5)
            ->get();

        $alertasLista = Programa::with('ativo')
            ->where('status', Programa::STATUS_VENCIDA)
            ->orderByRaw("CASE prioridade WHEN 'Alta' THEN 1 WHEN 'Media' THEN 2 ELSE 3 END")
            ->orderBy('data_programada')
            ->take(3)
            ->get();

        $ultimasManutencoes = Programa::with('ativo')
            ->latest()
            ->take(3)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Custos de manutenção
        |--------------------------------------------------------------------------
        |
        | A própria aplicação usa os Programas com status "Concluida" como
        | histórico de manutenção (HistoricoController e detalhes do ativo).
        | Portanto, o gráfico precisa usar a mesma fonte de verdade: programas
        | concluídos, agrupados pelo mês real da data_conclusao.
        |
        | range(6, 0) gera 7 meses únicos: 6 anteriores + o mês atual.
        |
        */
        $meses = collect(range(6, 0))
            ->map(fn (int $i) => now()->copy()->subMonths($i)->startOfMonth())
            ->values();

        $inicioPeriodoCustos = $meses->first()->copy()->startOfMonth()->toDateString();
        $fimPeriodoCustos = now()->toDateString();

        $periodoSql = DB::connection()->getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', data_conclusao)"
            : "DATE_FORMAT(data_conclusao, '%Y-%m')";

        $custosPorMes = Programa::completedThrough($fimPeriodoCustos)
            ->whereBetween('data_conclusao', [$inicioPeriodoCustos, $fimPeriodoCustos])
            ->selectRaw("{$periodoSql} as periodo")
            ->selectRaw('SUM(COALESCE(custo, 0)) as total')
            ->groupBy('periodo')
            ->orderBy('periodo')
            ->pluck('total', 'periodo');

        $custosManutencao = [
            'labels' => $meses
                ->map(fn (Carbon $mes) => $mes->translatedFormat('M'))
                ->values(),
            'series' => $meses
                ->map(fn (Carbon $mes) => (float) $custosPorMes->get($mes->format('Y-m'), 0))
                ->values(),
        ];

        /*
        |--------------------------------------------------------------------------
        | Rentabilização por categoria
        |--------------------------------------------------------------------------
        |
        | O módulo de Rentabilização considera rentáveis apenas os estados
        | normalizados por Rentabilizacao::rentavelRawStatuses(). O Dashboard deve
        | aplicar exatamente a mesma regra, em vez de misturar registos "Block",
        | "Em análise", "Inativo", etc.
        |
        | A coleção completa é usada para os indicadores (melhor categoria e maior
        | margem). Apenas as 5 categorias com maior receita são mostradas no gráfico.
        |
        */
        $rentabilizacaoPorCategoria = Categoria::query()
            ->join('ativos', 'ativos.categoria_id', '=', 'categorias.id')
            ->join('rentabilizacaos', 'rentabilizacaos.ativo_id', '=', 'ativos.id')
            ->whereNull('ativos.deleted_at')
            ->whereNull('rentabilizacaos.deleted_at')
            ->whereIn('rentabilizacaos.status', Rentabilizacao::rentavelRawStatuses())
            ->groupBy('categorias.id', 'categorias.name')
            ->selectRaw('categorias.id as categoria_id')
            ->selectRaw('categorias.name as categoria')
            ->selectRaw('COALESCE(SUM(CAST(rentabilizacaos.receita_estimada AS DECIMAL(15,2))), 0) as receita')
            ->selectRaw('COALESCE(SUM(CAST(rentabilizacaos.custos_associados AS DECIMAL(15,2))), 0) as custo')
            ->get();

        $rentabilizacaoCategoria = $rentabilizacaoPorCategoria
            ->sortByDesc(fn ($item) => (float) $item->receita)
            ->take(5)
            ->values();

        $melhorCategoria = $rentabilizacaoPorCategoria
            ->sortByDesc(fn ($item) => (float) $item->receita - (float) $item->custo)
            ->first();

        $maiorMargem = $rentabilizacaoPorCategoria
            ->map(fn ($item) => (float) $item->receita - (float) $item->custo)
            ->max() ?? 0;

        /*
        |--------------------------------------------------------------------------
        | Séries preparadas para os gráficos
        |--------------------------------------------------------------------------
        */
        $ativosCategoriaLabels = $categoriasDistribuicao->pluck('name')->values();
        $ativosCategoriaSeries = $categoriasDistribuicao
            ->pluck('total')
            ->map(fn ($total) => (int) $total)
            ->values();

        $custosLabels = collect($custosManutencao['labels'])->values();
        $custosSeries = collect($custosManutencao['series'])
            ->map(fn ($total) => (float) $total)
            ->values();

        $custoAtual = (float) ($custosSeries->last() ?? 0);
        $custoAnterior = (float) ($custosSeries->slice(-2, 1)->first() ?? 0);
        $variacaoCustosDisponivel = $custoAnterior > 0;
        $variacaoCustosPercentual = $variacaoCustosDisponivel
            ? (($custoAtual - $custoAnterior) / $custoAnterior) * 100
            : 0;

        $rentCategorias = $rentabilizacaoCategoria
            ->pluck('categoria')
            ->map(fn ($categoria) => $categoria ?: 'Sem categoria')
            ->values();
        $rentReceita = $rentabilizacaoCategoria
            ->pluck('receita')
            ->map(fn ($valor) => (float) $valor)
            ->values();
        $rentCusto = $rentabilizacaoCategoria
            ->pluck('custo')
            ->map(fn ($valor) => (float) $valor)
            ->values();

        // ROI consolidado de todas as rentabilizações consideradas rentáveis.
        // Fórmula: ((receita total - custo total) / custo total) * 100.
        $totaisRentabilizacao = Rentabilizacao::query()
            ->whereIn('status', Rentabilizacao::rentavelRawStatuses())
            ->selectRaw('COALESCE(SUM(CAST(receita_estimada AS DECIMAL(15,2))), 0) as receita_total')
            ->selectRaw('COALESCE(SUM(CAST(custos_associados AS DECIMAL(15,2))), 0) as custo_total')
            ->first();

        $rentTotalReceita = (float) ($totaisRentabilizacao->receita_total ?? 0);
        $rentTotalCusto = (float) ($totaisRentabilizacao->custo_total ?? 0);
        $roiRentabilizacao = $rentTotalCusto > 0
            ? (($rentTotalReceita - $rentTotalCusto) / $rentTotalCusto) * 100
            : 0;

        return view('dashboard.index', [
            'totalAtivos' => $totalAtivos,
            'novosEsteMes' => $novosEsteMes,
            'registosAno' => $registosAno,
            'progressoMeta' => $progressoMeta,
            'valorPatrimonial' => $valorPatrimonial,
            'valorAquisicao' => $valorAquisicao,
            'percentualVariacaoPatrimonial' => $percentualVariacaoPatrimonial,
            'percentualValorRemanescente' => $percentualValorRemanescente,
            'totalProgramas' => $totalProgramas,
            'manutencoesPendentes' => $manutencoesPendentes,
            'manutencoesEmAndamento' => $manutencoesEmAndamento,
            'manutencoesConcluidas' => $manutencoesConcluidas,
            'manutencoesVencidas' => $manutencoesVencidas,
            'percentualExecucaoManutencao' => $percentualExecucaoManutencao,
            'percentualManutencoesVencidas' => $percentualManutencoesVencidas,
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
            'variacaoCustosDisponivel' => $variacaoCustosDisponivel,
            'rentCategorias' => $rentCategorias,
            'rentReceita' => $rentReceita,
            'rentCusto' => $rentCusto,
            'roiRentabilizacao' => $roiRentabilizacao,
        ]);
    }
}
