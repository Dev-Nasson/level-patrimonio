<?php

namespace App\Support;

use App\Models\Ativo;
use App\Models\Compra;
use App\Models\Historico;
use App\Models\Movimentacoe;
use App\Models\Programa;
use App\Models\Racionalizacao;
use App\Models\Rentabilizacao;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class RelatorioBuilder {

    public static function tipos(): array {
        return [

            'ativos' => 'Ativos',
            'compras' => 'Compras',
            'movimentacoes' => 'Movimentações',
            'rentabilizacoes' => 'Rentabilizações',
            'racionalizacoes' => 'Racionalizações',
            'programas' => 'Programas de manutenção',
            'historicos' => 'Históricos de manutenção de ativos.',
        ];
    }

    public static function build(Request $request, bool $forPdf = false): array {


        $tipo = $request->string('tipo_relatorio')->toString() ?: 'ativos';
        if (! array_key_exists($tipo, self::tipos())) {
            $tipo = 'ativos';
        }

        $query = self::baseQuery($tipo);
        self::applyDateFilters($query, $tipo, $request);
        self::applyCommonFilters($query, $tipo, $request);
        self::applySpecificFilters($query, $tipo, $request);
        self::applyOrdering($query, $tipo);

        $limit = $forPdf ? 1000 : max(1, min((int) $request->input('limite', 150), 500));
        $items = $query->limit($limit)->get();

        return [

            'tipo' => $tipo,
            'titulo' => self::titulo($tipo),
            'subtitulo' => self::subtitulo($request),
            'columns' => self::columns($tipo),
            'rows' => self::rows($tipo, $items),
            'summary' => self::summary($tipo, $items),
            'count' => $items->count(),
            'active_filters' => self::activeFilters($request),
            'generated_at' => now(),

        ];
    }

    public static function titulo(string $tipo): string {

        return 'Relatório de ' . (self::tipos()[$tipo] ?? 'Ativos');
    }

    public static function columns(string $tipo): array {

        return match ($tipo) {

            'compras' => ['#', 'Data', 'Fornecedor', 'Ativo(s)', 'Itens', 'Total', 'Status', 'Observações'],
            'movimentacoes' => ['#', 'Data', 'Ativo', 'Origem', 'Destino', 'Motivo', 'Status'],
            'rentabilizacoes' => ['#', 'Registo', 'Ativo', 'Categoria', 'Tipo', 'Receita', 'Custos', 'Resultado Líquido', 'ROI (%)', 'Período', 'Status'],
            'racionalizacoes' => ['#', 'Registo', 'Código', 'Ativo', 'Área', 'Origem', 'Proposta', 'Motivo', 'Estado'],
            'programas' => ['#', 'Programada', 'Conclusão', 'Ativo', 'Área', 'Técnico', 'Tipo', 'Prioridade', 'Custo', 'Status'],
            'historicos' => ['#', 'Início', 'Conclusão', 'Ativo', 'Técnico', 'Tipo', 'Custo', 'Descrição'],
            default => ['#', 'Etiqueta', 'Descrição', 'Categoria', 'Marca', 'Responsável', 'Área', 'Aquisição', 'Valor', 'Valor atual', 'Estado', 'Status'],
        };
    }

    protected static function baseQuery(string $tipo): Builder {

        return match ($tipo) {

            'compras' => Compra::query()->with(['fornecedor', 'detalhes.ativo:id,etiqueta,descricao']),
            'movimentacoes' => Movimentacoe::query()->with(['ativo.categoria', 'ativo.marca', 'areaOrigem', 'areaDestino']),
            'rentabilizacoes' => Rentabilizacao::query()->with(['ativo.categoria', 'ativo.marca']),
            'racionalizacoes' => Racionalizacao::query()->with(['ativo.categoria', 'ativo.marca', 'area']),
            'programas' => Programa::query()->with(['ativo.categoria', 'ativo.marca', 'area', 'tecnico']),
            'historicos' => Historico::query()->with(['ativo.categoria', 'ativo.marca', 'tecnico']),
            default => Ativo::query()->with(['categoria', 'subcategoria', 'marca', 'modelo', 'responsavel', 'area.polo', 'fornecedor']),

        };
    }

    protected static function applyOrdering(Builder $query, string $tipo): void {

        match ($tipo) {

            'compras' => $query->orderByDesc('data_compra')->orderByDesc('id'),
            'movimentacoes' => $query->orderByDesc('data_movimentacao')->orderByDesc('id'),
            'programas' => $query->orderByDesc('data_programada')->orderByDesc('id'),
            'historicos' => $query->orderByDesc('data_inicio')->orderByDesc('id'),
            default => $query->orderByDesc('created_at')->orderByDesc('id'),

        };

    }

    protected static function applyDateFilters(Builder $query, string $tipo, Request $request): void {

        $field = match ($tipo) {

            'compras' => 'data_compra',
            'movimentacoes' => 'data_movimentacao',
            'programas' => 'data_programada',
            'historicos' => 'data_inicio',
            'ativos' => 'data_aquisicao',
            default => 'created_at',

        };

        $mode = $request->string('modo_data')->toString() ?: 'todos';
        [$inicio, $fim] = self::resolveDateRange($request, $mode);

        if (! $inicio || ! $fim) {
            return;
        }

        if ($field === 'created_at') {
            $query->whereBetween($field, [$inicio->copy()->startOfDay(), $fim->copy()->endOfDay()]);
            return;
        }

        $query->whereBetween($field, [$inicio->toDateString(), $fim->toDateString()]);
    }

    protected static function applyCommonFilters(Builder $query, string $tipo, Request $request): void {

        $search = trim((string) $request->input('search'));
        $categoriaId = $request->input('categoria_id');
        $subcategoriaId = $request->input('subcategoria_id');
        $marcaId = $request->input('marca_id');
        $areaId = $request->input('area_id');
        $fornecedorId = $request->input('fornecedor_id');
        $responsavelId = $request->input('responsavel_id');
        $estado = $request->input('estado');
        $status = $request->input('status');

        if ($tipo === 'ativos') {

            $query
                ->when($search !== '', function (Builder $q) use ($search) {
                    $q->where(function (Builder $sub) use ($search) {
                        $sub->where('etiqueta', 'like', "%{$search}%")
                            ->orWhere('descricao', 'like', "%{$search}%")
                            ->orWhereHas('categoria', fn (Builder $r) => $r->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('marca', fn (Builder $r) => $r->where('name', 'like', "%{$search}%"))
                            ->orWhereHas('responsavel', fn (Builder $r) => $r->where('name', 'like', "%{$search}%"));
                    });
                })

                ->when($categoriaId, fn (Builder $q) => $q->where('categoria_id', $categoriaId))
                ->when($subcategoriaId, fn (Builder $q) => $q->where('subcategoria_id', $subcategoriaId))
                ->when($marcaId, fn (Builder $q) => $q->where('marca_id', $marcaId))
                ->when($areaId, fn (Builder $q) => $q->where('area_id', $areaId))
                ->when($fornecedorId, fn (Builder $q) => $q->where('fornecedor_id', $fornecedorId))
                ->when($responsavelId, fn (Builder $q) => $q->where('user_id', $responsavelId))
                ->when($estado, fn (Builder $q) => $q->where('estado', $estado))
                ->when($status, fn (Builder $q) => $q->where('status', $status));

            self::applyNumericRange($query, 'valor_aquisicao', $request->input('valor_min'), $request->input('valor_max'));
            self::applyNumericRange($query, 'valor_atual', $request->input('valor_atual_min'), $request->input('valor_atual_max'));

            if ($request->filled('manutencao_racionalizavel')) {
                $query->where('manutencao_racionalizavel', $request->boolean('manutencao_racionalizavel'));
            }

            return;
        }

        if ($status) {
            if ($tipo === 'rentabilizacoes') {
                self::applyRentabilizacaoStatusFilter($query, (string) $status);
            } else {
                $query->where('status', $status);
            }
        }

        if ($tipo === 'compras') {
            $query
                ->when($search !== '', function (Builder $q) use ($search) {

                    $q->where(function (Builder $sub) use ($search) {
                        $sub->where('obs', 'like', "%{$search}%")
                            ->orWhereHas('fornecedor', fn (Builder $r) => $r->where('nome', 'like', "%{$search}%"))
                            ->orWhereHas('detalhes', fn (Builder $r) => $r->where('descricao', 'like', "%{$search}%"))
                            ->orWhereHas('detalhes.ativo', function (Builder $r) use ($search) {
                                $r->where('etiqueta', 'like', "%{$search}%")
                                ->orWhere('descricao', 'like', "%{$search}%");
                            });
                    });
                })

                ->when($fornecedorId, fn (Builder $q) => $q->where('fornecedor_id', $fornecedorId));

            self::applyNumericRange($query, 'total_compra', $request->input('valor_min'), $request->input('valor_max'));
            return;
        }

        $query->when($search !== '', function (Builder $q) use ($search, $tipo) {

            $q->where(function (Builder $sub) use ($search, $tipo) {
                $sub->whereHas('ativo', function (Builder $rel) use ($search) {
                    $rel->where('etiqueta', 'like', "%{$search}%")
                        ->orWhere('descricao', 'like', "%{$search}%");
                });

                match ($tipo) {

                    'movimentacoes' => $sub->orWhere('motivo', 'like', "%{$search}%")
                        ->orWhereHas('areaOrigem', fn (Builder $r) => $r->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('areaDestino', fn (Builder $r) => $r->where('name', 'like', "%{$search}%")),
                    'rentabilizacoes' => $sub->orWhere('observacoes', 'like', "%{$search}%")
                        ->orWhere('tipo_rentabilizacao', 'like', "%{$search}%"),
                    'racionalizacoes' => $sub->orWhere('codigo', 'like', "%{$search}%")
                        ->orWhere('origem', 'like', "%{$search}%")
                        ->orWhere('proposta', 'like', "%{$search}%")
                        ->orWhere('motivo', 'like', "%{$search}%"),
                    'programas' => $sub->orWhere('descricao', 'like', "%{$search}%")
                        ->orWhereHas('area', fn (Builder $r) => $r->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('tecnico', fn (Builder $r) => $r->where('name', 'like', "%{$search}%")),
                    'historicos' => $sub->orWhere('descricao_servico', 'like', "%{$search}%")
                        ->orWhere('observacoes', 'like', "%{$search}%")
                        ->orWhereHas('tecnico', fn (Builder $r) => $r->where('name', 'like', "%{$search}%")),
                    default => null,

                };
            });
        });

        if (in_array($tipo, ['movimentacoes', 'rentabilizacoes', 'racionalizacoes', 'programas', 'historicos'], true)) {
            $query
                ->when($categoriaId, fn (Builder $q) => $q->whereHas('ativo', fn (Builder $r) => $r->where('categoria_id', $categoriaId)))
                ->when($subcategoriaId, fn (Builder $q) => $q->whereHas('ativo', fn (Builder $r) => $r->where('subcategoria_id', $subcategoriaId)))
                ->when($marcaId, fn (Builder $q) => $q->whereHas('ativo', fn (Builder $r) => $r->where('marca_id', $marcaId)));
        }

        if (in_array($tipo, ['programas', 'historicos'], true)) {
            $query->when($responsavelId, fn (Builder $q) => $q->where('user_id', $responsavelId));
        }

        if (in_array($tipo, ['racionalizacoes', 'programas'], true)) {
            $query->when($areaId, fn (Builder $q) => $q->where('area_id', $areaId));
        }
    }

    protected static function applySpecificFilters(Builder $query, string $tipo, Request $request): void {
        match ($tipo) {
            'movimentacoes' => self::filterMovimentacoes($query, $request),
            'rentabilizacoes' => self::filterRentabilizacoes($query, $request),
            'racionalizacoes' => self::filterRacionalizacoes($query, $request),
            'programas' => self::filterProgramas($query, $request),
            'historicos' => self::filterHistoricos($query, $request),
            default => null,
        };
    }

    protected static function filterMovimentacoes(Builder $query, Request $request): void {
        $query
            ->when($request->input('area_origem_id'), fn (Builder $q, $value) => $q->where('area_origen_id', $value))
            ->when($request->input('area_destino_id'), fn (Builder $q, $value) => $q->where('area_destino_id', $value));
    }

    protected static function filterRentabilizacoes(Builder $query, Request $request): void {
        $query
            ->when($request->input('tipo_rentabilizacao'), fn (Builder $q, $value) => $q->where('tipo_rentabilizacao', $value))
            ->when($request->input('periodo_rentabilizacao'), fn (Builder $q, $value) => $q->where('periodo', $value));
        self::applyNumericRange($query, 'receita_estimada', $request->input('receita_min'), $request->input('receita_max'));
        self::applyNumericRange($query, 'custos_associados', $request->input('custo_min'), $request->input('custo_max'));
        self::applyNumericRange($query, 'roi_calculado', $request->input('roi_min'), $request->input('roi_max'));
    }

    protected static function applyRentabilizacaoStatusFilter(Builder $query, string $status): void
    {
        $normalizedStatus = Rentabilizacao::normalizeStatus($status);

        if ($normalizedStatus === Rentabilizacao::STATUS_RENTAVEL) {
            $query->whereIn('status', Rentabilizacao::rentavelRawStatuses());
            return;
        }

        if ($normalizedStatus === Rentabilizacao::STATUS_NAO_RENTAVEL) {
            $query->whereIn('status', Rentabilizacao::naoRentavelRawStatuses());
            return;
        }

        $query->where('status', $status);
    }

    protected static function filterRacionalizacoes(Builder $query, Request $request): void {
        $query
            ->when($request->input('estado_racionalizacao'), fn (Builder $q, $value) => $q->where('estado', $value))
            ->when($request->input('origem_racionalizacao'), fn (Builder $q, $value) => $q->where('origem', $value));
    }

    protected static function filterProgramas(Builder $query, Request $request): void
    {
        $query
            ->when($request->input('tipo_manutencao'), fn (Builder $q, $value) => $q->where('tipo_manutencao', $value))
            ->when($request->input('prioridade'), fn (Builder $q, $value) => $q->where('prioridade', $value));

        self::applyNumericRange($query, 'custo', $request->input('custo_min'), $request->input('custo_max'));
    }

    protected static function filterHistoricos(Builder $query, Request $request): void
    {
        $query->when($request->input('tipo_manutencao'), fn (Builder $q, $value) => $q->where('tipo_manutencao', $value));
        self::applyNumericRange($query, 'custo', $request->input('custo_min'), $request->input('custo_max'));
    }

    protected static function rows(string $tipo, Collection $items): array {

        return $items->values()->map(function ($item, int $index) use ($tipo) {
            
            $ordem = $index + 1;

            return match ($tipo) {

                'compras' => [

                    $ordem,
                    self::date($item->data_compra),
                    $item->fornecedor?->nome ?? '—',
                    self::purchaseAssetsLabel($item),
                    (string) $item->detalhes->count(),
                    self::currency($item->total_compra),
                    $item->status ?? '—',
                    $item->obs ?: '—',
                ],

                'movimentacoes' => [
                    $ordem,
                    self::date($item->data_movimentacao),
                    trim(($item->ativo?->etiqueta ? $item->ativo->etiqueta . ' - ' : '') . ($item->ativo?->descricao ?? '—')),
                    $item->areaOrigem?->name ?? '—',
                    $item->areaDestino?->name ?? '—',
                    $item->motivo ?? '—',
                    $item->status ?? '—',
                ],

                'rentabilizacoes' => [
                    $ordem,
                    self::dateTime($item->created_at),
                    trim(($item->ativo?->etiqueta ? $item->ativo->etiqueta . ' - ' : '') . ($item->ativo?->descricao ?? '—')),
                    $item->ativo?->categoria?->name ?? '—',
                    $item->tipo_rentabilizacao ?? '—',
                    self::currency($item->receita_estimada),
                    self::currency($item->custos_associados),
                    self::currency($item->resultado_liquido),
                    self::percent($item->roi_calculado),
                    $item->periodo ?? '—',
                    Rentabilizacao::normalizeStatus($item->status ?? null),
                ],

                'racionalizacoes' => [
                    $ordem,
                    self::dateTime($item->created_at),
                    $item->codigo ?? '—',
                    trim(($item->ativo?->etiqueta ? $item->ativo->etiqueta . ' - ' : '') . ($item->ativo?->descricao ?? '—')),
                    $item->area?->name ?? '—',
                    $item->origem ?? '—',
                    $item->proposta ?? '—',
                    $item->motivo ?? '—',
                    $item->estado ?? '—',
                ],

                'programas' => [
                    $ordem,
                    self::date($item->data_programada),
                    self::date($item->data_conclusao),
                    trim(($item->ativo?->etiqueta ? $item->ativo->etiqueta . ' - ' : '') . ($item->ativo?->descricao ?? '—')),
                    $item->area?->name ?? '—',
                    $item->tecnico?->name ?? '—',
                    $item->tipo_manutencao ?? '—',
                    $item->prioridade ?? '—',
                    self::currency($item->custo),
                    $item->status ?? '—',
                ],

                'historicos' => [
                    $ordem,
                    self::date($item->data_inicio),
                    self::date($item->data_conclusao),
                    trim(($item->ativo?->etiqueta ? $item->ativo->etiqueta . ' - ' : '') . ($item->ativo?->descricao ?? '—')),
                    $item->tecnico?->name ?? '—',
                    $item->tipo_manutencao ?? '—',
                    self::currency($item->custo),
                    $item->descricao_servico ?? '—',
                ],

                default => [

                    $ordem,
                    $item->etiqueta,
                    $item->descricao,
                    $item->categoria?->name ?? '—',
                    $item->marca?->name ?? '—',
                    $item->responsavel?->name ?? '—',
                    $item->area?->name ?? '—',
                    self::date($item->data_aquisicao),
                    self::currency($item->valor_aquisicao),
                    self::currency($item->valor_atual),
                    $item->estado ?? '—',
                    $item->status ?? '—',
                ],
            };
        })->all();
    }

    protected static function summary(string $tipo, Collection $items): array {

        return match ($tipo) {

            'compras' => [

                ['label' => 'Total de compras', 'value' => (string) $items->count()],
                ['label' => 'Montante total', 'value' => self::currency($items->sum('total_compra'))],
                ['label' => 'Média por compra', 'value' => self::currency($items->avg('total_compra'))],
            ],

            'movimentacoes' => [

                ['label' => 'Total de movimentações', 'value' => (string) $items->count()],
                ['label' => 'Concluídas', 'value' => (string) $items->where('status', 'Concluída')->count()],
                ['label' => 'Em trânsito', 'value' => (string) $items->where('status', 'Em trânsito')->count()],

            ],


            'rentabilizacoes' => [

                ['label' => 'Total de registos', 'value' => (string) $items->count()],
                ['label' => 'Receita total', 'value' => self::currency($items->sum(fn ($item) => (float) $item->receita_estimada))],
                ['label' => 'Resultado líquido total', 'value' => self::currency($items->sum(fn ($item) => (float) $item->resultado_liquido))],
                ['label' => 'ROI médio', 'value' => self::percent($items->avg(fn ($item) => (float) $item->roi_calculado))],

            ],

            'racionalizacoes' => [

                ['label' => 'Total de propostas', 'value' => (string) $items->count()],
                ['label' => 'Aprovadas', 'value' => (string) $items->where('estado', 'Aprovada')->count()],
                ['label' => 'Pendentes', 'value' => (string) $items->where('estado', 'Pendente')->count()],

            ],

            'programas' => [

                ['label' => 'Programas listados', 'value' => (string) $items->count()],
                ['label' => 'Custo previsto', 'value' => self::currency($items->sum('custo'))],
                ['label' => 'Concluídos', 'value' => (string) $items->where('status', 'Concluida')->count()],

            ],


            'historicos' => [

                ['label' => 'Históricos listados', 'value' => (string) $items->count()],
                ['label' => 'Custo realizado', 'value' => self::currency($items->sum('custo'))],
                ['label' => 'Preventivas', 'value' => (string) $items->where('tipo_manutencao', 'Preventiva')->count()],

            ],


            default => [

                ['label' => 'Total de ativos', 'value' => (string) $items->count()],
                ['label' => 'Valor de aquisição', 'value' => self::currency($items->sum('valor_aquisicao'))],
                ['label' => 'Valor atual', 'value' => self::currency($items->sum(fn ($item) => (float) ($item->valor_atual ?? 0)))],

            ],

        };

    }

    protected static function resolveDateRange(Request $request, string $mode): array {

        $today = now()->startOfDay();

        return match ($mode) {

            'dia' => self::singleDayRange($request->input('data_dia')),
            'semana' => self::weekRange($request->input('semana_ref')),
            'mes' => self::monthRange($request->input('mes_ref')),
            'ano' => self::yearRange($request->input('ano_ref')),
            'intervalo' => self::customRange($request->input('data_inicio'), $request->input('data_fim')),
            'ultimos_7' => [$today->copy()->subDays(6), $today->copy()->endOfDay()],
            'ultimos_30' => [$today->copy()->subDays(29), $today->copy()->endOfDay()],
            'ultimos_90' => [$today->copy()->subDays(89), $today->copy()->endOfDay()],
            default => [null, null],

        };
    }

    protected static function activeFilters(Request $request): array {

        $filters = [];

        $map = [

            'search' => 'Pesquisa',
            'modo_data' => 'Modo de data',
            'data_dia' => 'Dia',
            'semana_ref' => 'Semana',
            'mes_ref' => 'Mês',
            'ano_ref' => 'Ano',
            'data_inicio' => 'Data inicial',
            'data_fim' => 'Data final',
            'categoria_id' => 'Categoria',
            'subcategoria_id' => 'Subcategoria',
            'marca_id' => 'Marca',
            'area_id' => 'Área',
            'fornecedor_id' => 'Fornecedor',
            'responsavel_id' => 'Responsável/Técnico',
            'estado' => 'Estado',
            'status' => 'Status',
            'tipo_manutencao' => 'Tipo de manutenção',
            'prioridade' => 'Prioridade',
            'area_origem_id' => 'Área de origem',
            'area_destino_id' => 'Área de destino',
            'tipo_rentabilizacao' => 'Tipo de rentabilização',
            'periodo_rentabilizacao' => 'Período da rentabilização',
            'estado_racionalizacao' => 'Estado da racionalização',
            'origem_racionalizacao' => 'Origem',
            'valor_min' => 'Valor mínimo',
            'valor_max' => 'Valor máximo',
            'valor_atual_min' => 'Valor atual mínimo',
            'valor_atual_max' => 'Valor atual máximo',
            'receita_min' => 'Receita mínima',
            'receita_max' => 'Receita máxima',
            'custo_min' => 'Custo mínimo',
            'custo_max' => 'Custo máximo',
            'roi_min' => 'ROI mínimo',
            'roi_max' => 'ROI máximo',

        ];

        foreach ($map as $key => $label) {
            $value = $request->input($key);
            if ($value === null || $value === '') {
                continue;
            }
            $filters[] = ['label' => $label, 'value' => (string) $value];
        }

        return $filters;
    }

    protected static function subtitulo(Request $request): string
    {
        $modo = $request->input('modo_data');

        return match ($modo) {
            'dia' => 'Consulta diária',
            'semana' => 'Consulta semanal',
            'mes' => 'Consulta mensal',
            'ano' => 'Consulta anual',
            'intervalo' => 'Consulta por intervalo de datas',
            'ultimos_7' => 'Consulta dos últimos 7 dias',
            'ultimos_30' => 'Consulta dos últimos 30 dias',
            'ultimos_90' => 'Consulta dos últimos 90 dias',
            default => 'Consulta geral com filtros avançados',
        };
    }

    protected static function applyNumericRange(Builder $query, string $field, mixed $min, mixed $max): void
    {
        if ($min !== null && $min !== '') {
            $query->where($field, '>=', (float) $min);
        }

        if ($max !== null && $max !== '') {
            $query->where($field, '<=', (float) $max);
        }
    }

    protected static function date(mixed $value): string
    {
        if (! $value) {
            return '-';
        }

        return Carbon::parse($value)->format('d/m/Y');
    }

    protected static function dateTime(mixed $value): string
    {
        if (! $value) {
            return '-';
        }

        return Carbon::parse($value)->format('d/m/Y H:i');
    }

    protected static function purchaseAssetsLabel(Compra $compra): string
    {
        $ativos = $compra->detalhes
            ->map(function ($detalhe) {
                $etiqueta = trim((string) ($detalhe->ativo?->etiqueta ?? ''));
                $descricao = trim((string) ($detalhe->ativo?->descricao ?? $detalhe->descricao ?? ''));

                $label = trim($etiqueta !== '' ? $etiqueta . ($descricao !== '' ? ' - ' . $descricao : '') : $descricao);
                return trim((string) preg_replace('/\s+/', ' ', $label));
            })
            ->filter(fn ($item) => $item !== '')
            ->unique()
            ->values();

        if ($ativos->isEmpty()) {
            return '—';
        }

        return $ativos->implode(PHP_EOL);
    }

    protected static function currency(mixed $value): string
    {
        return number_format((float) ($value ?? 0), 2, ',', '.') . ' Kz';
    }

    protected static function percent(mixed $value): string
    {
        return number_format((float) ($value ?? 0), 2, ',', '.') . ' %';
    }

    protected static function singleDayRange(?string $date): array
    {
        if (! $date) {
            return [null, null];
        }

        $day = Carbon::parse($date);
        return [$day->copy()->startOfDay(), $day->copy()->endOfDay()];
    }

    protected static function weekRange(?string $week): array
    {
        if (! $week) {
            return [null, null];
        }

        [$year, $weekNumber] = explode('-W', $week);
        $start = Carbon::now()->setISODate((int) $year, (int) $weekNumber)->startOfWeek();
        return [$start, $start->copy()->endOfWeek()];
    }

    protected static function monthRange(?string $month): array
    {
        if (! $month) {
            return [null, null];
        }

        $start = Carbon::createFromFormat('Y-m', $month)->startOfMonth();
        return [$start, $start->copy()->endOfMonth()];
    }

    protected static function yearRange(?string $year): array
    {
        if (! $year) {
            return [null, null];
        }

        $start = Carbon::createFromDate((int) $year, 1, 1)->startOfYear();
        return [$start, $start->copy()->endOfYear()];
    }

    protected static function customRange(?string $start, ?string $end): array
    {
        if (! $start || ! $end) {
            return [null, null];
        }

        $inicio = Carbon::parse($start)->startOfDay();
        $fim = Carbon::parse($end)->endOfDay();

        if ($inicio->gt($fim)) {
            [$inicio, $fim] = [$fim->copy()->startOfDay(), $inicio->copy()->endOfDay()];
        }

        return [$inicio, $fim];
    }

    public static function filterOptions(): array {

        return [
            'status_ativos' => ['Activo', 'Pendente', 'Inactivo'],
            'estado_ativos' => ['Operacional', 'Em Manutenção', 'Inativo'],
            'status_compras' => ['Pendente', 'Em Processo', 'Entregue', 'Cancelada'],
            'status_movimentacoes' => ['Pendente', 'Concluída', 'Em trânsito'],
            'status_rentabilizacoes' => [Rentabilizacao::STATUS_RENTAVEL, Rentabilizacao::STATUS_NAO_RENTAVEL],
            'status_programas' => ['Pendente', 'Em Andamento', 'Concluida', 'Vencida'],
            'status_racionalizacoes' => ['Pendente', 'Aprovada', 'Rejeitada'],
            'tipos_manutencao' => ['Preventiva', 'Corretiva'],
            'prioridades' => ['Baixa', 'Media', 'Alta'],
            'tipos_rentabilizacao' => ['Aluguer', 'Partilha', 'Partilha interna', 'Revenda', 'Uso interno'],
            'periodos_rentabilizacao' => ['Mensal', 'Trimestral', 'Semestral', 'Anual'],
            'origens_racionalizacao' => ['Logistica', 'TI', 'Financeira', 'Operacional'],
            'modos_data' => [
                'todos' => 'Sem filtro de data',
                'dia' => 'Por dia',
                'semana' => 'Por semana',
                'mes' => 'Por mês',
                'ano' => 'Por ano',
                'intervalo' => 'Entre duas datas',
                'ultimos_7' => 'Últimos 7 dias',
                'ultimos_30' => 'Últimos 30 dias',
                'ultimos_90' => 'Últimos 90 dias',
            ],
        ];
    }
}
