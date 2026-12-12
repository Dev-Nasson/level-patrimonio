@extends('layouts.app')

@section('title', 'Relatórios')

@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Gestão de Património
        @endslot
        @slot('title')
            Relatórios
        @endslot
    @endcomponent

    <style>
        .report-shell .card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .06);
        }

        .report-hero {
            background: linear-gradient(135deg, #18263a 0%, #223b59 100%);
            color: #fff;
            border-radius: 20px;
            padding: 1.4rem;
        }

        .report-hero .report-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .4rem .75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            color: rgba(255, 255, 255, .95);
            font-size: .78rem;
            margin-right: .5rem;
            margin-top: .45rem;
        }

        .filter-card {
            background: #fff;
        }

        .filter-card .card-body {
            max-height: calc(100vh - 112px);
            overflow-y: auto;
            overscroll-behavior: contain;
            scrollbar-gutter: stable;
        }

        .filter-card .section-title {
            font-size: .86rem;
            font-weight: 700;
            letter-spacing: .02em;
            color: #334155;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .filter-soft {
            background: #f8fafc;
            border: 1px solid #e9eef5;
            border-radius: 16px;
            padding: 1rem;
            height: 100%;
        }

        .summary-tile {
            border-radius: 18px;
            background: #fff;
            border: 1px solid #eef2f7;
            padding: 1rem 1.1rem;
            height: 100%;
        }

        .summary-tile .label {
            color: #64748b;
            font-size: .82rem;
            margin-bottom: .35rem;
        }

        .summary-tile .value {
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .report-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            padding: .35rem .7rem;
            font-size: .78rem;
            margin: 0 .5rem .5rem 0;
        }

        .table-report thead th {
            background: #f8fafc;
            color: #334155;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .table-report tbody td {
            vertical-align: top;
        }

        .table-report tbody td.report-assets-cell {
            line-height: 1.35;
        }

        .table-report tbody td.report-assets-cell .asset-item {
            display: block;
            margin-bottom: 8px;
        }

        .table-report tbody td.report-assets-cell .asset-item:last-child {
            margin-bottom: 0;
        }

        .sticky-actions {
            position: sticky;
            top: 88px;
        }

        .form-label.small-label {
            font-size: .79rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: .45rem;
        }

        @media (max-width: 991.98px) {
            .sticky-actions {
                position: static;
            }

            .filter-card .card-body {
                max-height: none;
                overflow-y: visible;
            }
        }
    </style>

    @if (session('error'))
        <div class="alert alert-danger alert-border-left alert-dismissible fade show" role="alert">
            <i class="ri-error-warning-line me-2 align-middle"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="report-shell">
        <div class="report-hero mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                <div>
                    <h4 class="mb-2 text-white"> Central de relatórios </h4>
                    <p class="mb-0 text-white-50">

                        Filtre por tipo, dia, semana, mês, ano, intervalo entre
                        datas e vários critérios operacionais antes
                        de visualizar ou exportar.

                    </p>

                    <div class="mt-2">
                        <span class="report-chip"><i class="ri-filter-3-line"></i> Filtros avançados</span>
                        <span class="report-chip"><i class="ri-file-pdf-line"></i> Visualizar PDF</span>
                        <span class="report-chip"><i class="ri-download-2-line"></i> Baixar PDF</span>
                    </div>

                </div>
                <div class="text-lg-end">
                    <div class="small text-white-50">Relatório selecionado</div>
                    <div class="fs-5 fw-semibold">{{ $titulo }}</div>
                    <div class="small text-white-50">{{ $subtitulo }}</div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-xl-4">
                <div class="card filter-card sticky-actions">
                    <div class="card-body p-4">
                        <form method="GET" action="{{ route('relatorios.index') }}" id="relatorioFilterForm">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="mb-1"> Filtros do relatório </h5>
                                    <p class="text-muted mb-0 small">
                                        Consulta profissional
                                        com múltiplos critérios.
                                    </p>
                                </div>
                                <a href="{{ route('relatorios.index') }}" class="btn btn-soft-secondary btn-sm">Limpar</a>
                            </div>

                            <div class="filter-soft mb-3">
                                <div class="section-title">Configuração principal</div>
                                <div class="row g-3">


                                    <div class="col-12">
                                        <label class="form-label small-label">Tipo de relatório</label>
                                        <select class="form-select" name="tipo_relatorio" id="tipo_relatorio">
                                            @foreach ($tiposRelatorio as $key => $label)
                                                <option value="{{ $key }}" @selected(request('tipo_relatorio', 'ativos') === $key)>
                                                    {{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small-label">Pesquisar</label>
                                        <input type="text" class="form-control" name="search"
                                            value="{{ request('search') }}"
                                            placeholder="Etiqueta, descrição, fornecedor, técnico...">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Modo de data</label>
                                        <select class="form-select" name="modo_data" id="modo_data">
                                            @foreach ($filterOptions['modos_data'] as $key => $label)
                                                <option value="{{ $key }}" @selected(request('modo_data', 'todos') === $key)>
                                                    {{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Limite de linhas</label>
                                        <input type="number" min="10" max="500" class="form-control"
                                            name="limite" value="{{ request('limite', 150) }}">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="dia">
                                        <label class="form-label small-label">Selecionar dia</label>
                                        <input type="date" class="form-control" name="data_dia"
                                            value="{{ request('data_dia') }}">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="semana">
                                        <label class="form-label small-label">Selecionar semana</label>
                                        <input type="week" class="form-control" name="semana_ref"
                                            value="{{ request('semana_ref') }}">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="mes">
                                        <label class="form-label small-label">Selecionar mês</label>
                                        <input type="month" class="form-control" name="mes_ref"
                                            value="{{ request('mes_ref') }}">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="ano">
                                        <label class="form-label small-label">Selecionar ano</label>
                                        <input type="number" min="2000" max="2100" class="form-control"
                                            name="ano_ref" value="{{ request('ano_ref', now()->year) }}">
                                    </div>

                                    <div class="col-md-6 d-none" data-date-mode="intervalo">
                                        <label class="form-label small-label">Data inicial</label>
                                        <input type="date" class="form-control" name="data_inicio"
                                            value="{{ request('data_inicio') }}">
                                    </div>

                                    <div class="col-md-6 d-none" data-date-mode="intervalo">
                                        <label class="form-label small-label">Data final</label>
                                        <input type="date" class="form-control" name="data_fim"
                                            value="{{ request('data_fim') }}">
                                    </div>

                                </div>
                            </div>

                            <div class="filter-soft mb-3">
                                <div class="section-title">Filtros operacionais</div>
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Categoria</label>

                                        <select class="form-select" name="categoria_id">
                                            <option value="">Todas</option>
                                            @foreach ($categorias as $categoria)
                                                <option value="{{ $categoria->id }}" @selected((string) request('categoria_id') === (string) $categoria->id)>
                                                    {{ $categoria->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Subcategoria</label>

                                        <select class="form-select" name="subcategoria_id">

                                            <option value="">Todas</option>
                                            @foreach ($subcategorias as $subcategoria)
                                                <option value="{{ $subcategoria->id }}" @selected((string) request('subcategoria_id') === (string) $subcategoria->id)>
                                                    {{ $subcategoria->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>


                                    <div class="col-md-6">
                                        <label class="form-label small-label">Marca</label>
                                        <select class="form-select" name="marca_id">
                                            <option value="">Todas</option>
                                            @foreach ($marcas as $marca)
                                                <option value="{{ $marca->id }}" @selected((string) request('marca_id') === (string) $marca->id)>
                                                    {{ $marca->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Área</label>
                                        <select class="form-select" name="area_id">
                                            <option value="">Todas</option>
                                            @foreach ($areas as $area)
                                                <option value="{{ $area->id }}" @selected((string) request('area_id') === (string) $area->id)>
                                                    {{ $area->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Fornecedor</label>
                                        <select class="form-select" name="fornecedor_id">
                                            <option value="">Todos</option>
                                            @foreach ($fornecedores as $fornecedor)
                                                <option value="{{ $fornecedor->id }}" @selected((string) request('fornecedor_id') === (string) $fornecedor->id)>
                                                    {{ $fornecedor->nome }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Responsável / Técnico</label>
                                        <select class="form-select" name="responsavel_id">
                                            <option value="">Todos</option>
                                            @foreach ($responsaveis as $responsavel)
                                                <option value="{{ $responsavel->id }}" @selected((string) request('responsavel_id') === (string) $responsavel->id)>
                                                    {{ $responsavel->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="filter-soft mb-3">
                                <div class="section-title">Filtros avançados</div>

                                <div class="row g-3">

                                    <div class="col-md-6"
                                        data-report-target="ativos compras movimentacoes rentabilizacoes racionalizacoes programas">
                                        <label class="form-label small-label">Status</label>
                                        <select class="form-select" name="status" id="status_filter"
                                            data-selected="{{ request('status') }}">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label">Estado do activo</label>
                                        <select class="form-select" name="estado">
                                            <option value="">Todos</option>
                                            @foreach ($filterOptions['estado_ativos'] as $item)
                                                <option value="{{ $item }}" @selected(request('estado') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label">Regime de amortização</label>
                                        <select class="form-select" name="regime_amortizacao">
                                            <option value="">Todos</option>
                                            @foreach ($filterOptions['regimes_amortizacao'] as $value => $label)
                                                <option value="{{ $value }}" @selected(request('regime_amortizacao') === $value)>
                                                    {{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label">Manutenção racionalizável</label>
                                        <select class="form-select" name="manutencao_racionalizavel">
                                            <option value="">Todos</option>
                                            <option value="1" @selected(request('manutencao_racionalizavel') === '1')>Sim</option>
                                            <option value="0" @selected(request('manutencao_racionalizavel') === '0')>Não</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="movimentacoes">
                                        <label class="form-label small-label">Área de origem</label>
                                        <select class="form-select" name="area_origem_id">
                                            <option value="">Todas</option>
                                            @foreach ($areas as $area)
                                                <option value="{{ $area->id }}" @selected((string) request('area_origem_id') === (string) $area->id)>
                                                    {{ $area->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="movimentacoes">
                                        <label class="form-label small-label">Área de destino</label>
                                        <select class="form-select" name="area_destino_id">
                                            <option value="">Todas</option>
                                            @foreach ($areas as $area)
                                                <option value="{{ $area->id }}" @selected((string) request('area_destino_id') === (string) $area->id)>
                                                    {{ $area->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label">Tipo de rentabilização</label>
                                        <select class="form-select" name="tipo_rentabilizacao">
                                            <option value="">Todos</option>
                                            @foreach ($filterOptions['tipos_rentabilizacao'] as $item)
                                                <option value="{{ $item }}" @selected(request('tipo_rentabilizacao') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label">Período da rentabilização</label>
                                        <select class="form-select" name="periodo_rentabilizacao">
                                            <option value="">Todos</option>
                                            @foreach ($filterOptions['periodos_rentabilizacao'] as $item)
                                                <option value="{{ $item }}" @selected(request('periodo_rentabilizacao') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="racionalizacoes">
                                        <label class="form-label small-label">Estado da racionalização</label>
                                        <select class="form-select" name="estado_racionalizacao">
                                            <option value="">Todos</option>
                                            @foreach ($filterOptions['status_racionalizacoes'] as $item)
                                                <option value="{{ $item }}" @selected(request('estado_racionalizacao') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="racionalizacoes">
                                        <label class="form-label small-label">Origem</label>
                                        <select class="form-select" name="origem_racionalizacao">
                                            <option value="">Todas</option>
                                            @foreach ($filterOptions['origens_racionalizacao'] as $item)
                                                <option value="{{ $item }}" @selected(request('origem_racionalizacao') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="programas">
                                        <label class="form-label small-label">Tipo de manutenção</label>
                                        <select class="form-select" name="tipo_manutencao">
                                            <option value="">Todos</option>
                                            @foreach ($filterOptions['tipos_manutencao'] as $item)
                                                <option value="{{ $item }}" @selected(request('tipo_manutencao') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="programas">

                                        <label class="form-label small-label"> Prioridade </label>

                                        <select class="form-select" name="prioridade">
                                            <option value="">Todas</option>

                                            @foreach ($filterOptions['prioridades'] as $item)
                                                <option value="{{ $item }}" @selected(request('prioridade') === $item)>
                                                    {{ $item }}</option>
                                            @endforeach

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label"> Valor mínimo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_min"
                                            value="{{ request('valor_min') }}">
                                    </div>


                                    <div class="col-md-6">
                                        <label class="form-label small-label"> Valor máximo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_max"
                                            value="{{ request('valor_max') }}">
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label"> Valor atual mínimo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_atual_min"
                                            value="{{ request('valor_atual_min') }}">
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label"> Valor atual máximo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_atual_max"
                                            value="{{ request('valor_atual_max') }}">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label"> Receita mín. </label>
                                        <input type="number" step="0.01" class="form-control" name="receita_min"
                                            value="{{ request('receita_min') }}">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes programas">
                                        <label class="form-label small-label"> Custo mín. </label>
                                        <input type="number" step="0.01" class="form-control" name="custo_min"
                                            value="{{ request('custo_min') }}">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label"> ROI mín.(%) </label>
                                        <input type="number" step="0.01" class="form-control" name="roi_min"
                                            value="{{ request('roi_min') }}">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label"> Receita máx. </label>
                                        <input type="number" step="0.01" class="form-control" name="receita_max"
                                            value="{{ request('receita_max') }}">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes programas">
                                        <label class="form-label small-label"> Custo máx. </label>
                                        <input type="number" step="0.01" class="form-control" name="custo_max"
                                            value="{{ request('custo_max') }}">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label">ROI máx. (%)</label>
                                        <input type="number" step="0.01" class="form-control" name="roi_max"
                                            value="{{ request('roi_max') }}">
                                    </div>

                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="ri-search-line align-bottom me-1"></i> Gerar pré-visualização
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="row g-3 mb-3">
                    @foreach ($summary as $item)
                        <div class="col-md-4">
                            <div class="summary-tile">
                                <div class="label">{{ $item['label'] }}</div>
                                <div class="value">{{ $item['value'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="card mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                            <div>
                                <h5 class="mb-1">{{ $titulo }}</h5>
                                <p class="text-muted mb-0">
                                    {{ $count }} registo(s) carregado(s) para a pré-visualização.
                                </p>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('relatorios.pdf', array_merge(request()->query(), ['download' => 0])) }}"
                                    class="btn btn-outline-primary" target="_blank">
                                    <i class="ri-eye-line align-bottom me-1"></i> Visualizar PDF
                                </a>
                                <a href="{{ route('relatorios.pdf', array_merge(request()->query(), ['download' => 1])) }}"
                                    class="btn btn-primary">
                                    <i class="ri-download-2-line align-bottom me-1"></i> Baixar PDF
                                </a>
                            </div>
                        </div>

                        @if (!empty($active_filters))
                            <div class="mt-3">
                                @foreach ($active_filters as $filter)
                                    <span class="report-badge">{{ $filter['label'] }}: {{ $filter['value'] }}</span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 table-report">
                                <thead>
                                    <tr>
                                        @foreach ($columns as $column)
                                            <th>{{ $column }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rows as $row)
                                        <tr>
                                            @foreach ($row as $cell)
                                                @php
                                                    $isCompraAssetsCell = $tipo === 'compras' && $loop->index === 3;
                                                @endphp
                                                <td @class(['report-assets-cell' => $isCompraAssetsCell])>
                                                    @if ($isCompraAssetsCell)
                                                        @php
                                                            $assetLines = preg_split('/\r\n|\r|\n/', (string) $cell) ?: [];
                                                            $assetLines = array_values(array_filter(array_map('trim', $assetLines), fn ($line) => $line !== ''));
                                                        @endphp
                                                        @if (empty($assetLines))
                                                            —
                                                        @else
                                                            @foreach ($assetLines as $assetLine)
                                                                <span class="asset-item">{{ $assetLine }}</span>
                                                            @endforeach
                                                        @endif
                                                    @else
                                                        {{ $cell }}
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ count($columns) }}" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="ri-file-search-line fs-2 d-block mb-2"></i>
                                                    Nenhum registo encontrado para os filtros informados.
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if ($rows->total() > 0)
                        <div class="card-footer bg-white border-top px-4 py-3">
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
                                <span class="text-muted small">
                                    A mostrar {{ $rows->firstItem() }}–{{ $rows->lastItem() }} de
                                    {{ $rows->total() }} registo(s)
                                </span>
                                @if ($rows->hasPages())
                                    @php
                                        $firstPageLink = max(1, $rows->currentPage() - 2);
                                        $lastPageLink = min($rows->lastPage(), $rows->currentPage() + 2);
                                    @endphp
                                    <nav aria-label="Paginação dos relatórios">
                                        <ul class="pagination pagination-sm mb-0">
                                            <li @class(['page-item', 'disabled' => $rows->onFirstPage()])>
                                                <a class="page-link" href="{{ $rows->previousPageUrl() ?: '#' }}"
                                                    aria-label="Página anterior">‹</a>
                                            </li>

                                            @if ($firstPageLink > 1)
                                                <li class="page-item"><a class="page-link" href="{{ $rows->url(1) }}">1</a></li>
                                                @if ($firstPageLink > 2)
                                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                                @endif
                                            @endif

                                            @foreach (range($firstPageLink, $lastPageLink) as $page)
                                                <li @class(['page-item', 'active' => $page === $rows->currentPage()])>
                                                    <a class="page-link" href="{{ $rows->url($page) }}">{{ $page }}</a>
                                                </li>
                                            @endforeach

                                            @if ($lastPageLink < $rows->lastPage())
                                                @if ($lastPageLink < $rows->lastPage() - 1)
                                                    <li class="page-item disabled"><span class="page-link">…</span></li>
                                                @endif
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $rows->url($rows->lastPage()) }}">
                                                        {{ $rows->lastPage() }}
                                                    </a>
                                                </li>
                                            @endif

                                            <li @class(['page-item', 'disabled' => ! $rows->hasMorePages()])>
                                                <a class="page-link" href="{{ $rows->nextPageUrl() ?: '#' }}"
                                                    aria-label="Página seguinte">›</a>
                                            </li>
                                        </ul>
                                    </nav>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection


@section('script')

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const tipoRelatorio = document.getElementById('tipo_relatorio');
            const modoData = document.getElementById('modo_data');
            const statusFilter = document.getElementById('status_filter');

            const statusMap = {!! json_encode([
                'ativos' => $filterOptions['status_ativos'],
                'compras' => $filterOptions['status_compras'],
                'movimentacoes' => $filterOptions['status_movimentacoes'],
                'rentabilizacoes' => $filterOptions['status_rentabilizacoes'],
                'racionalizacoes' => $filterOptions['status_racionalizacoes'],
                'programas' => $filterOptions['status_programas'],
            ]) !!};

            function toggleDateModeFields() {
                const mode = modoData?.value || 'todos';
                document.querySelectorAll('[data-date-mode]').forEach((element) => {
                    element.classList.toggle('d-none', element.dataset.dateMode !== mode);
                });
            }

            function hydrateStatusOptions() {
                if (!statusFilter) return;
                const tipo = tipoRelatorio?.value || 'ativos';
                const selected = statusFilter.dataset.selected || statusFilter.value || '';
                const options = statusMap[tipo] || [];
                const entries = Array.isArray(options)
                    ? options.map((item) => [item, item])
                    : Object.entries(options);

                statusFilter.innerHTML = '<option value="">Todos</option>' + entries.map(([value, label]) => {
                    const isSelected = selected === value ? ' selected' : '';
                    return `<option value="${value}"${isSelected}>${label}</option>`;
                }).join('');
            }

            function toggleReportFields() {
                const tipo = tipoRelatorio?.value || 'ativos';
                document.querySelectorAll('[data-report-target]').forEach((element) => {
                    const targets = (element.dataset.reportTarget || '').split(/\s+/).filter(Boolean);
                    element.classList.toggle('d-none', targets.length && !targets.includes(tipo));
                });
                hydrateStatusOptions();
            }

            tipoRelatorio?.addEventListener('change', function() {
                if (statusFilter) {
                    statusFilter.dataset.selected = '';
                }
                toggleReportFields();
            });
            modoData?.addEventListener('change', toggleDateModeFields);

            toggleDateModeFields();
            toggleReportFields();
        });
    </script>



@endsection
