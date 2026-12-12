@extends('layouts.app')

@section('title')
    @lang('translation.two-column')
@endsection

@section('content')
@section('title')
    @lang('translation.list-js')
@endsection

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />

    <style>
        #showModal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, 0.18);
        }

        #showModal .modal-header {
            background: linear-gradient(135deg, #1f2c3e 0%, #2e4765 100%);
        }

        #showModal .btn-close-white {
            filter: brightness(0) invert(1);
            opacity: .9;
        }

        .modal-soft-section {
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 1rem;
        }

        .rent-summary-bar {
            background: linear-gradient(135deg, rgba(13, 110, 253, .08), rgba(32, 201, 151, .10));
            border: 1px solid rgba(13, 110, 253, .08);
            border-radius: 16px;
            padding: 1rem 1.1rem;
        }

        .rent-summary-id {
            font-size: .8rem;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .rent-summary-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1f2c3e;
        }

        .rent-card {
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            padding: 1rem;
            height: 100%;
            transition: all .2s ease;
        }

        .rent-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .rent-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: .35rem;
        }

        .rent-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2c3e;
            line-height: 1.4;
            word-break: break-word;
        }

        .rent-kpi-card {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e7edf5;
            border-radius: 16px;
            padding: 1rem;
            text-align: center;
            height: 100%;
        }

        .rent-kpi-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: .45rem;
        }

        .rent-kpi-value {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1f2c3e;
        }

        .rent-observacoes-box {
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            padding: 1rem;
        }

        #rentabilizacaoTable td.ativo {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            min-width: 280px;
            max-width: 420px;
            line-height: 1.45;
        }

        #rentabilizacaoTable td.action {
            width: 1%;
            white-space: nowrap !important;
            vertical-align: middle;
        }

        #rentabilizacaoTable td.action .action-buttons {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center;
            justify-content: flex-start;
            gap: .5rem;
        }

        #rentabilizacaoTable td.action .action-buttons .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .35rem;
            min-height: auto !important;
            line-height: 1 !important;
            white-space: nowrap !important;
            color: #495057;
        }

        .view-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, #dde5ee, transparent);
            margin: .5rem 0 1rem;
        }
    </style>


@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Listar
        @endslot
        @slot('title')
            Rentabilização
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <h3 style="margin-top:20px; float: left; ">Rentabilização</h3>

            <div class="row align-items-center mb-3">

                <!-- 🔹 Cards à direita -->
                <!-- 🔹 Cards Rentabilização -->
                <div class="col d-flex justify-content-end">
                    <div class="rent-cards d-flex gap-3 flex-wrap justify-content-end">

                        <!-- 🔶 Receita Total -->
                        <div class="rent-card rent-card-orange">
                            <div class="rent-card-top">
                                <span class="rent-card-icon">
                                    <i class="ri-file-list-2-line"></i>
                                </span>
                                <span class="rent-card-title">Receita Total</span>
                            </div>

                            <div class="rent-card-value" id="totalceteitas">
                                0
                            </div>
                        </div>

                        <!-- 🔷 Custos Associados -->
                        <div class="rent-card rent-card-teal">
                            <div class="rent-card-top">
                                <span class="rent-card-icon">
                                    <i class="ri-database-2-line"></i>
                                </span>
                                <span class="rent-card-title">Custos Associados</span>
                            </div>

                            <div class="rent-card-value" id="custototal">
                                0
                            </div>
                        </div>

                        <!-- 🔵 Resultado Líquido -->
                        <div class="rent-card rent-card-red">
                            <div class="rent-card-top">
                                <span class="rent-card-icon">
                                    <i class="ri-line-chart-line"></i>
                                </span>
                                <span class="rent-card-title" title="ROI (Retorno sobre Investimento)">
                                    Resultado Líquido
                                </span>
                            </div>

                            <div class="rent-card-value" id="operacionais">
                                0
                            </div>

                            <div class="rent-card-roi  text-white small mt-2" id="roiMedio">
                                ROI Médio: 0,00%
                            </div>
                        </div>

                    </div>
                </div>

            </div>

            <div class="card">
                <div class="card-body">

                    <div class="listjs-table" id="rentabilizacaoList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                @can('rentabilizacao.create')
                                <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                    id="create-btn" data-bs-target="#showModal">
                                    <i class="ri-add-line align-bottom me-1"></i> Adicionar
                                </button>
                                @endcan
                            </div>

                            <div class="col-sm">
                                <div class="d-flex justify-content-sm-end gap-2 flex-wrap">
                                    <div style="width: 170px;">
                                        <label class="form-label mb-1" for="filterTipo">Tipo</label>
                                        <select class="form-select" id="filterTipo">
                                            <option value="">Todos</option>
                                            <option value="Locação">Locação</option>
                                            <option value="Produção">Produção</option>
                                            <option value="Serviços">Serviços</option>
                                        </select>
                                    </div>

                                    <div style="width: 160px;">
                                        <label class="form-label mb-1" for="filterPeriodo">Período</label>
                                        <select class="form-select" id="filterPeriodo">
                                            <option value="">Todos</option>
                                            <option value="Mensal">Mensal</option>
                                            <option value="Trimestral">Trimestral</option>
                                            <option value="Semestral">Semestral</option>
                                            <option value="Anual">Anual</option>
                                        </select>
                                    </div>

                                    <div style="width: 170px;">
                                        <label class="form-label mb-1" for="filterStatus">Status</label>
                                        <select class="form-select" id="filterStatus">
                                            <option value="">Todos</option>
                                            <option value="Rentável">Rentável</option>
                                            <option value="Não rentável">Não rentável</option>
                                            <option value="Auxiliar">Auxiliar</option>
                                        </select>
                                    </div>

                                    <div class="search-box ms-2 align-self-end">
                                        <input type="text" class="form-control search" placeholder="Pesquisar...">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive table-card mt-3 mb-1">
                            <table class="table align-middle table-nowrap" id="rentabilizacaoTable">
                                <thead class="table-light">

                                    <tr>

                                        <th class="sort" data-sort="id">Nº Ordem</th>
                                        <th class="sort" data-sort="ativo">Activo</th>
                                        <th class="sort" data-sort="tipo_rentabilizacao">Tipo</th>
                                        <th class="sort" data-sort="receita_estimada">Receita</th>
                                        <th class="sort" data-sort="custos_associados">Custos</th>
                                        <th class="sort" data-sort="resultado_liquido">Resultado Líquido</th>
                                        <th class="sort" data-sort="roi_calculado">ROI (%)</th>
                                        <th class="sort" data-sort="periodo">Período</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th>Ações</th>

                                    </tr>

                                </thead>

                                <tbody class="list form-check-all">

                                    <tr class="list-item">
                                        <td class="id fw-semibold"></td>
                                        <td class="ativo_id d-none"></td>
                                        <td class="ativo"></td>
                                        <td class="tipo_rentabilizacao"></td>
                                        <td class="receita_estimada"></td>
                                        <td class="custos_associados"></td>
                                        <td class="resultado_liquido"></td>
                                        <td class="roi_calculado"></td>
                                        <td class="periodo"></td>
                                        <td><span class="status"></span></td>

                                        <td class="action text-nowrap">

                                            <div class="action-buttons">



                                                @can('rentabilizacao.edit')
                                                <button class="btn btn-sm btn-primary text-white edit-item-btn"
                                                    data-bs-toggle="modal" data-bs-target="#showModal">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                                @endcan

                                                @can('rentabilizacao.delete')
                                                <button class="btn btn-sm btn-danger text-white remove-item-btn"
                                                    data-bs-toggle="modal" data-bs-target="#deleteRecordModal">
                                                    <i class="bx bx-trash"></i> 
                                                </button>
                                                @endcan

                                                @can('rentabilizacao.view')
                                                <button class="btn btn-sm btn-success text-white view-item-btn"
                                                    data-bs-toggle="modal" data-bs-target="#showModal"
                                                    title="Visualizar">
                                                    <i class="bx bx-show"></i>
                                                </button>
                                                @endcan


                                            </div>

                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            @include('pages.includes.notfound')
                        </div>

                        <div class="d-flex justify-content-end">
                            <div class="pagination-wrap hstack gap-2">
                                <a class="page-item pagination-prev disabled" href="javascript:void(0);">Previous</a>
                                <ul class="pagination listjs-pagination mb-0"></ul>
                                <a class="page-item pagination-next" href="javascript:void(0);">Next</a>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Modal Rentabilização --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header p-4">
                    <div>
                        <h5 class="modal-title text-white mb-1" id="exampleModalLabel">Adicionar rentabilização</h5>
                        <p class="mb-0 text-white-50 small" id="modal-subtitle">
                            Preencha os dados para registrar a rentabilização e calcular automaticamente o ROI
                        </p>
                    </div>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form needs-validation" id="rentabilizacaoForm" autocomplete="off" novalidate>
                    <div class="modal-body p-4">
                        <input type="text" id="id-field" class="form-control d-none" readonly />

                        {{-- Painel executivo para visualização --}}
                        <div id="rentabilizacao-view-panel" class="d-none">
                            <div class="rent-summary-bar mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <div class="rent-summary-id" id="view-codigo">RENT-0001</div>
                                        <div class="rent-summary-title" id="view-ativo-resumo">Activo não informado</div>
                                    </div>

                                    <div id="view-status-badge"></div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <div class="rent-kpi-card">
                                        <div class="rent-kpi-label">ID do registo</div>
                                        <div class="rent-kpi-value" id="view-id">-</div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="rent-kpi-card bg-white ">
                                        <div class="rent-kpi-label">Tipo</div>
                                        <div class="rent-kpi-value" id="view-tipo">-</div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="rent-kpi-card">
                                        <div class="rent-kpi-label">Período</div>
                                        <div class="rent-kpi-value" id="view-periodo">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <div class="rent-kpi-card">
                                        <div class="rent-kpi-label">Receita estimada</div>
                                        <div class="rent-kpi-value" id="view-receita">-</div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="rent-kpi-card">
                                        <div class="rent-kpi-label">Custos associados</div>
                                        <div class="rent-kpi-value" id="view-custos">-</div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="rent-kpi-card">
                                        <div class="rent-kpi-label">Resultado líquido</div>
                                        <div class="rent-kpi-value" id="view-resultado">-</div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="rent-kpi-card">
                                        <div class="rent-kpi-label">ROI calculado (%)</div>
                                        <div class="rent-kpi-value" id="view-roi">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="view-divider"></div>

                            <div class="mb-2">
                                <div class="rent-label">Observações</div>
                            </div>
                            <div class="rent-observacoes-box" id="view-observacoes">
                                Sem observações informadas
                            </div>
                        </div>

                        {{-- Formulário add/edit --}}
                        <div id="rentabilizacao-form-panel">
                            <div class="modal-soft-section">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Activo *</label>
                                        <select id="ativo-field" class="js-remote-select2 form-select"
                                            data-select2-resource="ativos" data-placeholder="-- Selecione --" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o activo.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Tipo *</label>
                                        <select class="form-select" id="tipo-field" required>
                                            <option value="">Selecione</option>
                                            <option value="Locação">Locação</option>
                                            <option value="Produção">Produção</option>
                                            <option value="Serviços">Serviços</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o tipo de rentabilização.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Receita Estimada *</label>
                                        <input id="receita-field" type="number" min="0" step="0.01"
                                            class="form-control" required />
                                        <div class="invalid-feedback">Informe a receita estimada.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Custos Associados *</label>
                                        <input id="custos-field" type="number" min="0" step="0.01"
                                            class="form-control" required />
                                        <div class="invalid-feedback">Informe os custos associados.</div>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Resultado Líquido</label>
                                        <input id="resultado-field" type="text" class="form-control" readonly />
                                        {{-- <small class="text-muted">Calculado automaticamente: Receita - Custos.</small> --}}
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">ROI (%)</label>
                                        <input id="roi-field" type="text" class="form-control" readonly />
                                        {{-- <small class="text-muted">ROI = ((Receita - Custos) / Custos) × 100.</small> --}}
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Período *</label>
                                        <select id="periodo-field" class="form-select" required>
                                            <option value="">Selecione</option>
                                            <option value="Mensal">Mensal</option>
                                            <option value="Trimestral">Trimestral</option>
                                            <option value="Semestral">Semestral</option>
                                            <option value="Anual">Anual</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o período.</div>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Status *</label>
                                        <select id="status-field" class="form-select" required>
                                            <option value="Rentável">Rentável</option>
                                            <option value="Não rentável">Não rentável</option>
                                            <option value="Auxiliar">Auxiliar</option>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Observações</label>
                                        <textarea id="observacoes-field" class="form-control" rows="4"
                                            placeholder="Escreva observações relevantes sobre a rentabilização"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer px-4 pb-4 pt-0 border-0">
                        <div class="hstack gap-2 justify-content-end w-100">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>

                            <button type="button" class="btn btn-outline-primary d-none" id="edit-from-view-btn">
                                Editar rentabilização
                            </button>

                            <button type="button" class="btn btn-primary" id="add-btn" data-mode="add">
                                Adicionar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('pages.includes.modals.delete')
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>

    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>

    {{-- ✅ troque o caminho para rentabilizacao --}}
    <script src="{{ URL::asset('build/js/patrimonio/rentablizacao/rentablizacao.js') }}?v={{ filemtime(public_path('build/js/patrimonio/rentablizacao/rentablizacao.js')) }}"></script>

    <script>
        $(function() {
            const $modal = $('#showModal');
            $modal.on('shown.bs.modal', function() {
                const $select = $(this).find('.js-example-basic-single');
                if ($select.hasClass('select2-hidden-accessible')) $select.select2('destroy');
                $select.select2({
                    dropdownParent: $modal,
                    width: '100%'
                });
            });
        });
    </script>

    <script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
