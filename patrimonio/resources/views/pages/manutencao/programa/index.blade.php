@extends('layouts.app')

@section('title')
    Programas
@endsection

@section('css')
    <link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"
        type="text/css" />
    <style>
        #showModalprograma .modal-content {
            border: none;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, 0.18);
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
        }

        #showModalprograma #programaForm {
            display: flex;
            flex-direction: column;
            min-height: 0;
            flex: 1 1 auto;
        }

        #showModalprograma .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        #showModalprograma .modal-footer {
            flex-shrink: 0;
        }

        .programa-summary-bar {
            background: linear-gradient(135deg, #1f2c3e 0%, #2f425b 100%);
            border-radius: 14px;
            padding: 1rem 1.25rem;
            color: #fff;
        }

        .programa-summary-id {
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255, 255, 255, .72);
            margin-bottom: .35rem;
        }

        .programa-summary-title {
            font-size: 1.05rem;
            font-weight: 600;
        }

        .programa-view-card,
        .programa-view-image-card {
            background: #f8fafc;
            border: 1px solid #e9edf4;
            border-radius: 14px;
            padding: 1rem;
            height: 100%;
        }

        .programa-view-label {
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c7a8c;
            margin-bottom: .35rem;
        }

        .programa-view-value {
            color: #253041;
            font-weight: 600;
            word-break: break-word;
        }

        .programa-view-description {
            min-height: 110px;
            white-space: pre-wrap;
        }

        #programaList td.ativo {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            min-width: 280px;
            max-width: 420px;
            line-height: 1.45;
        }

        .programa-view-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #dfe6ef;
            background: #fff;
        }

        .programa-view-caption {
            margin-top: .85rem;
        }

        .programa-view-caption .programa-view-value {
            font-weight: 500;
        }

        .modal-soft-section {
            background: #f8fafc;
            border: 1px solid #e9edf4;
            border-radius: 14px;
            padding: 1rem;
        }

        .programa-actions-cell {
            white-space: nowrap;
        }

        .programa-actions {
            display: inline-flex;
            align-items: center;
            flex-wrap: nowrap;
            gap: .5rem;
        }

        .programa-actions .btn {
            flex: 0 0 auto;
        }
    </style>
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Listar
        @endslot

        @slot('title')
            Manutenção - Programas
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="row align-items-center mb-3">
                <div class="col-auto">
                    @can('programa.create')
                    <button type="button" class="btn btn-primary px-4 py-2" data-bs-toggle="modal" id="create-btn"
                        data-bs-target="#showModalprograma">
                        <i class="ri-add-line align-bottom me-1"></i> Adicionar
                    </button>
                    @endcan
                </div>

                <div class="col d-flex justify-content-end gap-3 flex-wrap">
                    <div class="kpi-box">
                        <div class="kpi-left bg-primary-light"><i class="ri-checkbox-line text-primary"></i></div>
                        <div class="kpi-content">
                            <span class="kpi-label">Total Programadas</span>
                            <h4 class="kpi-number" id="totalProgramadas">0</h4>
                        </div>
                    </div>

                    <div class="kpi-box">
                        <div class="kpi-left bg-warning-light"><i class="ri-time-line text-warning"></i></div>
                        <div class="kpi-content">
                            <span class="kpi-label">Pendentes</span>
                            <h4 class="kpi-number" id="pendentes">0</h4>
                        </div>
                    </div>

                    <div class="kpi-box">
                        <div class="kpi-left bg-info-light"><i class="ri-loader-4-line text-info"></i></div>
                        <div class="kpi-content">
                            <span class="kpi-label">Em Andamento</span>
                            <h4 class="kpi-number" id="emAndamento">0</h4>
                        </div>
                    </div>

                    <div class="kpi-box">
                        <div class="kpi-left bg-success-light"><i class="ri-checkbox-circle-line text-success"></i></div>
                        <div class="kpi-content">
                            <span class="kpi-label">Concluídas</span>
                            <h4 class="kpi-number text-success" id="concluidas">0</h4>
                        </div>
                    </div>

                    <div class="kpi-box">
                        <div class="kpi-left bg-danger-light"><i class="ri-close-circle-line text-danger"></i></div>
                        <div class="kpi-content">
                            <span class="kpi-label">Vencidas</span>
                            <h4 class="kpi-number text-danger" id="vencidas">0</h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="programaList">
                        <div class="row g-3 mb-3 align-items-end">
                            <div class="col d-flex justify-content-end gap-3 flex-wrap">
                                <div style="width: 170px;">
                                    <label class="form-label">Activo</label>
                                    <select class="form-select" id="filterAtivo">
                                        <option value="">Todos</option>
                                    </select>
                                </div>

                                <div style="width: 170px;">
                                    <label class="form-label">Área</label>
                                    <select class="form-select" id="filterArea">
                                        <option value="">Todas</option>
                                    </select>
                                </div>

                                <div style="width: 150px;">
                                    <label class="form-label">Prioridade</label>
                                    <select class="form-select" id="filterPrioridade">
                                        <option value="">Todas</option>
                                        <option value="Baixa">Baixa</option>
                                        <option value="Media">Media</option>
                                        <option value="Alta">Alta</option>
                                    </select>
                                </div>

                                <div style="width: 170px;">
                                    <label class="form-label">Status</label>
                                    <select class="form-select" id="filterStatus">
                                        <option value="">Todos</option>
                                        <option value="Pendente">Pendente</option>
                                        <option value="Em Andamento">Em Andamento</option>
                                        <option value="Concluida">Concluida</option>
                                        <option value="Vencida">Vencida</option>
                                    </select>
                                </div>

                                <div style="width: 170px;">
                                    <label class="form-label">Responsável</label>
                                    <select class="form-select" id="filterResponsavel">
                                        <option value="">Todos</option>
                                    </select>
                                </div>

                                <div style="width:220px;">
                                    <label class="form-label">Pesquisar</label>
                                    <div class="position-relative">
                                        <input type="text" id="filterSearch" class="form-control search"
                                            placeholder="Pesquisar...">
                                        <i class="ri-search-line position-absolute top-50 end-0 translate-middle-y me-3"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive table-card mt-3 mb-1">
                            <table class="table align-middle table-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sort" data-sort="ordem" style="width: 90px;">Nº Ordem</th>
                                        <th class="sort" data-sort="ativo">Activo</th>
                                        <th class="sort" data-sort="area">Área</th>
                                        <th class="sort" data-sort="tecnico">Responsável</th>
                                        <th class="d-none sort" data-sort="tipo_manutencao">Tipo</th>
                                        <th class="sort" data-sort="prioridade">Prioridade</th>
                                        <th class="sort" data-sort="data_programada">Data Programada</th>
                                        <th class="d-none sort" data-sort="data_conclusao">Data de Conclusão</th>
                                        <th class="sort" data-sort="custo">Custo</th>
                                        <th class="sort" data-sort="data_proxima">Próxima</th>
                                        <th class="d-none sort" data-sort="frequencia">Frequência</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th style="width: 220px;">Ações</th>
                                    </tr>
                                </thead>

                                <tbody class="list form-check-all">
                                    <tr class="list-item">
                                        <td class="ordem fw-semibold"></td>
                                        <td class="id d-none"></td>
                                        <td class="ativo_id d-none"></td>
                                        <td class="area_id d-none"></td>
                                        <td class="user_id d-none"></td>
                                        <td class="descricao d-none"></td>
                                        <td class="data_conclusao d-none"></td>
                                        <td class="custo d-none"></td>
                                        <td class="ativo"></td>
                                        <td class="area"></td>
                                        <td class="tecnico"></td>
                                        <td class="tipo_manutencao d-none"></td>
                                        <td class="prioridade"></td>
                                        <td class="data_programada"></td>
                                        <td class="data_conclusao_display d-none"></td>
                                        <td class="custo_display"></td>
                                        <td class="data_proxima"></td>
                                        <td class="frequencia d-none"></td>
                                        <td class="status"></td>
                                        <td class="programa-actions-cell">
                                            <div class="programa-actions">
                                                @can('programa.view')
                                                <button class="btn btn-sm btn-success view-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModalprograma" title="Visualizar">
                                                    <i class="bx bx-show"></i>
                                                </button>
                                                @endcan

                                                @can('programa.edit')
                                                <button class="btn btn-sm btn-primary edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModalprograma" title="Editar">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                                @endcan

                                                @can('programa.delete')
                                                <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#deleteRecordModal" title="Remover">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="noresult" style="display:none;">
                                <div class="text-center p-4">
                                    <h5>Nenhum resultado encontrado</h5>
                                </div>
                            </div>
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

    <div class="modal fade" id="showModalprograma" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content" style="border: none;">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <div>
                        <h5 class="modal-title text-white mb-1" id="exampleModalLabel">Adicionar programa</h5>
                        <p class="mb-0 text-white-50 small" id="modal-subtitle">
                            Preencha os dados para registrar a manutenção programada do activo.
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form needs-validation" id="programaForm" autocomplete="off" novalidate>
                    <div class="modal-body">
                        <input type="text" id="id-field" class="form-control d-none" readonly />

                        <div id="programa-view-panel" class="d-none">
                            <div class="programa-summary-bar mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <div class="programa-summary-id" id="view-codigo">PROG-0000</div>
                                        <div class="programa-summary-title" id="view-ativo-resumo">Activo não informado</div>
                                    </div>
                                    <div id="view-status-badge"></div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-lg-5">
                                    <div class="programa-view-image-card">
                                        <img src="{{ asset('build/images/placeholder.png') }}" alt="Imagem do activo"
                                            class="programa-view-image" id="view-ativo-image">

                                        <div class="programa-view-caption">
                                            <div class="programa-view-label">Etiqueta do activo</div>
                                            <div class="programa-view-value" id="view-ativo-etiqueta">-</div>
                                        </div>

                                        <div class="programa-view-caption">
                                            <div class="programa-view-label">Descrição do activo</div>
                                            <div class="programa-view-value" id="view-ativo-descricao">-</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-7">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Activo</div>
                                                <div class="programa-view-value" id="view-ativo">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Área</div>
                                                <div class="programa-view-value" id="view-area">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Responsável</div>
                                                <div class="programa-view-value" id="view-responsavel">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Tipo de manutenção</div>
                                                <div class="programa-view-value" id="view-tipo">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Prioridade</div>
                                                <div class="programa-view-value" id="view-prioridade">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Frequência</div>
                                                <div class="programa-view-value" id="view-frequencia">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Data programada</div>
                                                <div class="programa-view-value" id="view-data-programada">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Data próxima</div>
                                                <div class="programa-view-value" id="view-data-proxima">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Data de conclusão</div>
                                                <div class="programa-view-value" id="view-data-conclusao">-</div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="programa-view-card">
                                                <div class="programa-view-label">Custo</div>
                                                <div class="programa-view-value" id="view-custo">-</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="programa-view-card">
                                <div class="programa-view-label">Descrição</div>
                                <div class="programa-view-value programa-view-description" id="view-descricao">
                                    Sem descrição informada.
                                </div>
                            </div>
                        </div>

                        <div id="programa-form-panel">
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
                                        <label class="form-label">Área *</label>
                                        <select id="area-field" class="js-remote-select2 form-select"
                                            data-select2-resource="areas" data-placeholder="-- Selecione --" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione a área.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Data Programada *</label>
                                        <input id="data_programada-field" type="date" class="form-control" required />
                                        <div class="invalid-feedback">Informe a data programada.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Data Conclusão</label>
                                        <input id="data_conclusao-field" type="date" max="{{ now()->toDateString() }}"
                                            class="form-control" />
                                        <div class="form-text">Obrigatória apenas quando o estado for Concluída; não pode estar no futuro.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Data Próxima</label>
                                        <input id="data_proxima-field" type="date" class="form-control" />
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Custo (Kz)</label>
                                        <input id="custo-field" type="number" step="0.01" min="0" class="form-control" />
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Prioridade *</label>
                                        <select id="prioridade-field" class="form-select" required>
                                            <option value="Baixa">Baixa</option>
                                            <option value="Media" selected>Media</option>
                                            <option value="Alta">Alta</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione a prioridade.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Frequência</label>
                                        <select id="frequencia-field" class="form-select">
                                            <option value="">-- Selecione --</option>
                                            <option value="Mensal">Mensal</option>
                                            <option value="Trimestral">Trimestral</option>
                                            <option value="Semestral">Semestral</option>
                                            <option value="Anual">Anual</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Responsável (Técnico) *</label>
                                        <select id="user-field" class="js-remote-select2 form-select"
                                            data-select2-resource="responsaveis" data-placeholder="-- Selecione --" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o responsável.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Tipo de Manutenção *</label>
                                        <select id="tipo-field" class="form-select" required>
                                            <option value="Preventiva">Preventiva</option>
                                            <option value="Corretiva">Corretiva</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o tipo de manutenção.</div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Status *</label>
                                        <select id="status-field" class="form-select" required>
                                            <option value="Pendente">Pendente</option>
                                            <option value="Em Andamento">Em Andamento</option>
                                            <option value="Concluida">Concluida</option>
                                            <option value="Vencida">Vencida</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o status.</div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label">Descrição</label>
                                        <textarea id="descricao-field" class="form-control" rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                        <button type="button" class="btn btn-primary d-none" id="edit-from-view-btn">Editar</button>
                        <button type="button" class="btn btn-primary" id="add-btn" data-mode="add">Adicionar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('pages.includes.modals.delete')
@endsection

@section('script')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>
    <script>
        $(function() {
            const $modal = $('#showModalprograma');

            $modal.on('shown.bs.modal', function() {
                const $select = $(this).find('.js-example-basic-single');

                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    dropdownParent: $modal,
                    width: '100%'
                });
            });
        });
    </script>
    <script src="{{ URL::asset('build/js/patrimonio/programa/programa.js') }}?v={{ filemtime(public_path('build/js/patrimonio/programa/programa.js')) }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
