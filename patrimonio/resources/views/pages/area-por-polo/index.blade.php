@extends('layouts.app')

@section('title', 'Área por Polo')

@section('css')
    <link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1') Estrutura @endslot
        @slot('title') Área por Polo @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="areaPorPoloList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                @can('area.create')
                                    <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModal">
                                        <i class="ri-link align-bottom me-1"></i> Vincular área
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
                            <table class="table align-middle table-nowrap" id="areaPorPoloTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:90px;">Nº Ordem</th>
                                        <th class="d-none sort" data-sort="id">ID</th>
                                        <th class="sort" data-sort="area_nome">Área</th>
                                        <th class="sort" data-sort="polo_nome">Polo</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <tr>
                                        <td class="ordem"></td>
                                        <td class="id d-none"></td>
                                        <td class="area_nome"></td>
                                        <td class="polo_nome"></td>
                                        <td class="status"></td>
                                        <td class="action"></td>
                                    </tr>
                                </tbody>
                            </table>
                            @include('pages.includes.notfound')
                        </div>

                        <div class="d-flex justify-content-end">
                            <div class="pagination-wrap hstack gap-2">
                                <a class="page-item pagination-prev disabled" href="javascript:void(0);">Anterior</a>
                                <ul class="pagination listjs-pagination mb-0"></ul>
                                <a class="page-item pagination-next" href="javascript:void(0);">Seguinte</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="showModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel">Vincular área ao polo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        id="close-modal"></button>
                </div>
                <form id="areaPorPoloForm" class="needs-validation" novalidate>
                    <div class="modal-body">
                        <input type="hidden" id="id-field">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="area-field" class="form-label">Área</label>
                                <select id="area-field" class="form-select" required>
                                    <option value="">Selecione a área</option>
                                </select>
                                <div class="invalid-feedback">Selecione a área.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="polo-field" class="form-label">Polo</label>
                                <select id="polo-field" class="form-select" required>
                                    <option value="">Selecione o polo</option>
                                </select>
                                <div class="invalid-feedback">Selecione o polo.</div>
                            </div>
                            <div class="col-12">
                                <label for="status-field" class="form-label">Status</label>
                                <select id="status-field" class="form-select" required>
                                    <option value="Active">Activo</option>
                                    <option value="Block">Inativo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                        <button type="button" class="btn btn-primary" id="save-btn" data-mode="add">Vincular</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('pages.includes.modals.delete')
@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/patrimonio/area-por-polo/area-por-polo.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
