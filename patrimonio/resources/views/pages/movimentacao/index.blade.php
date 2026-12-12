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
            border: none;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, 0.18);
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
        }

        #showModal .modal-header {
            background: #1f2c3e;
        }

        #showModal #movimentacaoForm {
            display: flex;
            flex-direction: column;
            min-height: 0;
            flex: 1 1 auto;
        }

        #showModal .modal-body {
            flex: 1 1 auto;
            min-height: 0;
            overflow-y: auto;
            overscroll-behavior: contain;
        }

        #showModal .modal-footer {
            flex-shrink: 0;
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

        .mov-card {
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            padding: 1rem;
            height: 100%;
            transition: all .2s ease;
        }

        .mov-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .mov-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: .35rem;
        }

        .mov-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2c3e;
            line-height: 1.4;
            word-break: break-word;
        }

        .mov-route {
            background: #f8fafc;
            border: 1px dashed #cfd8e3;
            border-radius: 14px;
            padding: 1rem;
        }

        .mov-route-step {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .mov-route-box {
            flex: 1;
            min-width: 180px;
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 12px;
            padding: .9rem 1rem;
        }

        .mov-route-arrow {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0d6efd;
        }

        .mov-motivo-box {
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            padding: 1rem;
            min-height: 110px;
            color: #495057;
            line-height: 1.7;
            white-space: pre-line;
        }

        .mov-summary-bar {
            background: linear-gradient(135deg, rgba(13, 110, 253, .08), rgba(32, 201, 151, .08));
            border: 1px solid rgba(13, 110, 253, .08);
            border-radius: 16px;
            padding: 1rem 1.1rem;
        }

        .mov-summary-id {
            font-size: .8rem;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .mov-summary-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1f2c3e;
        }

        #movimentacaoTable td.ativo {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            min-width: 280px;
            max-width: 420px;
            line-height: 1.45;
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
            movimentação
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">

            <h3>Movimentação</h3>

            <div class="card">
                <div class="card-body">
                    <!-- ✅ ID TEM QUE SER movimencacaoList -->
                    <div class="listjs-table" id="movimentacaoList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                @can('movimentacao.create')
                                <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                    id="create-btn" data-bs-target="#showModal">
                                    <i class="ri-add-line align-bottom me-1"></i> Adicionar
                                </button>
                                @endcan
                            </div>

                            <div class="col-sm">
                                <div class="d-flex justify-content-sm-end">
                                    <div class="search-box ms-2">
                                        <input type="text" class="form-control search" placeholder="Pesquisar...">
                                        <i class="ri-search-line search-icon"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive table-card mt-3 mb-1">
                            <table class="table align-middle table-nowrap" id="movimentacaoTable">
                                <thead class="table-light">

                                    <tr>

                                        {{-- <th scope="col" style="width: 50px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="checkAll"
                                                    value="option">
                                            </div>
                                        </th> --}}

                                        <th class="sort" data-sort="ordem">Nº Ordem</th>
                                        <th class="sort" data-sort="ativo">Activo</th>
                                        <th class="sort" data-sort="area_origem">Área Origem</th>
                                        <th class="sort" data-sort="area_destino">Área Destino</th>
                                        <th class="sort" data-sort="data_movimentacao">Data</th>
                                        {{-- <th class="sort" data-sort="motivo">Motivo</th> --}}
                                        <th class="sort" data-sort="status">Status</th>
                                        <th class="sort" data-sort="action">Ações</th>
                                    </tr>
                                </thead>

                                <!-- ✅ class="list" é obrigatório para List.js -->
                                <tbody class="list form-check-all">
                                    <!-- ✅ ESTA LINHA É O TEMPLATE DO LIST.JS -->

                                    <tr class="list-item">

                                        {{-- <th scope="row">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </th> --}}

                                        <td class="ordem fw-semibold"></td>
                                        <td class="id d-none"></td>
                                        <!-- IDs escondidos (para editar/visualizar) -->
                                        <td class="ativo_id d-none"></td>
                                        <td class="user_id d-none"></td>
                                        <td class="area_origen_id d-none"></td>
                                        <td class="area_destino_id d-none"></td>

                                        <!-- Campos visíveis -->
                                        <td class="ativo"></td>
                                        <td class="area_origem"></td>
                                        <td class="area_destino"></td>
                                        <td class="data_movimentacao"></td>
                                        {{-- <td class="motivo"></td> --}}
                                        <td><span class="status"></span></td>

                                        <td class="action">
                                            <div class="d-flex flex-wrap gap-2">



                                                @can('movimentacao.edit')
                                                <button class="btn btn-sm btn-primary edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal">
                                                    <i class="bx bx-edit-alt"></i>
                                                </button>
                                                @endcan

                                                @can('movimentacao.delete')
                                                <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#deleteRecordModal">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                                @endcan

                                                @can('movimentacao.view')
                                                <button class="btn btn-sm btn-success view-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal" title="Visualizar">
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

    {{-- Modal Movimentação --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content" style="border: none;">
                <div class="modal-header p-3">
                    <div>
                        <h5 class="modal-title text-white" id="exampleModalLabel">Adicionar movimentação</h5>
                        <p class="mb-0 text-white-50 small" id="modal-subtitle">
                            Preencha os dados para registrar a movimentação do activo
                        </p>
                    </div>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form" id="movimentacaoForm" autocomplete="off">
                    <div class="modal-body">

                        <div class="mb-3" id="modal-id" style="display: none;">
                            <label for="id-field" class="form-label">ID</label>
                            <input type="text" id="id-field" class="form-control" placeholder="ID" readonly />
                        </div>

                        {{-- Painel profissional de visualização --}}
                        <div id="movimentacao-view-panel" class="d-none">
                            <div class="mov-summary-bar mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <div class="mov-summary-id" id="view-codigo">MOV-0001</div>
                                        <div class="mov-summary-title" id="view-ativo-resumo">Activo não informado</div>
                                    </div>

                                    <div id="view-status-badge"></div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-3">
                                    <div class="mov-card">
                                        <div class="mov-label">ID do registo</div>
                                        <div class="mov-value" id="view-id">-</div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mov-card">
                                        <div class="mov-label">Data da movimentação</div>
                                        <div class="mov-value" id="view-data">-</div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mov-card">
                                        <div class="mov-label">Activo</div>
                                        <div class="mov-value" id="view-ativo">-</div>
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="mov-card">
                                        <div class="mov-label">Responsável</div>
                                        <div class="mov-value" id="view-responsavel">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="mov-route mb-3">
                                <div class="mov-label mb-3">Fluxo da movimentação</div>

                                <div class="mov-route-step">
                                    <div class="mov-route-box">
                                        <div class="mov-label">Área de origem</div>
                                        <div class="mov-value" id="view-origem">-</div>
                                    </div>

                                    <div class="mov-route-arrow">→</div>

                                    <div class="mov-route-box">
                                        <div class="mov-label">Área de destino</div>
                                        <div class="mov-value" id="view-destino">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="view-divider"></div>

                            <div class="mb-2">
                                <div class="mov-label">Motivo da movimentação</div>
                            </div>
                            <div class="mov-motivo-box" id="view-motivo">
                                Sem motivo informado
                            </div>
                        </div>

                        {{-- Painel de formulário para add/edit --}}
                        <div id="movimentacao-form-panel">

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
                                        <label class="form-label"> Data da movimentação* </label>
                                        <input id="data-movimentacao-field" type="date" class="form-control"
                                            required />
                                        <div class="invalid-feedback">Informe a data da movimentação.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"> Área de origem </label>
                                        <select id="area-origem-field" class="js-remote-select2 form-select"
                                            data-select2-resource="areas-polo" data-placeholder="-- Nenhuma --">
                                            <option value="">-- Nenhuma --</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"> Área de destino </label>
                                        <select id="area-destino-field" class="js-remote-select2 form-select"
                                            data-select2-resource="areas-polo" data-placeholder="-- Nenhuma --">
                                            <option value="">-- Nenhuma --</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"> Responsável *</label>
                                        <select id="responsavel-field" class="js-remote-select2 form-select"
                                            data-select2-resource="responsaveis" data-placeholder="-- Selecione --" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o responsável.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label"> Status *</label>
                                        <select id="status-field" class="js-example-basic-single form-select" required>
                                            <option value="">-- Selecione --</option>
                                            <option value="Active">Activo</option>
                                            <option value="Block">Inativo</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o status.</div>
                                    </div>

                                    <div class="col-12">

                                        <label class="form-label"> Motivo </label>

                                        <textarea id="motivo-field" class="form-control" rows="4" placeholder="Descreva o motivo da movimentação">
                                    </textarea>
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <div class="hstack gap-2 justify-content-end w-100">

                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>

                            <button type="button" class="btn btn-outline-primary d-none" id="edit-from-view-btn">
                                Editar movimentação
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

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
<!-- listjs init -->
{{-- <script src="{{ URL::asset('build/js/pages/listjs.init.js') }}"></script> --}}
<script src="{{ URL::asset('build/js/patrimonio/movimentacao/movimentacao.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>

<!--select2 cdn-->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>

<script>
    $(function() {
        const $modal = $('#showModal');

        $modal.on('shown.bs.modal', function() {
            const $select = $(this).find('.js-example-basic-single');

            // evita inicialização duplicada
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



<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
