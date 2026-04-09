@extends('layouts.app')
@section('title')
    @lang('translation.two-column')
@endsection
@section('content')
@section('title')
    @lang('translation.list-js')
@endsection

@section('css')
    <link href="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            ACL
        @endslot
        @slot('title')
            Permissões
        @endslot
    @endcomponent

    <div class="row">

        <div class="col-lg-12">

            <h3>Permissões</h3>

            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="permissionList">

                        <div class="row g-4 mb-3">

                            <div class="col-sm-auto">
                                @can('permission.create')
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

                            <table class="table align-middle table-nowrap" id="permissionTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sort" data-sort="ordem">#</th>
                                        <th class="sort" data-sort="perm_name">Permissão</th>
                                        <th class="sort" data-sort="module">Módulo</th>
                                        <th class="sort" data-sort="action_name">Ação</th>
                                        <th class="sort" data-sort="action">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="list permission-list">
                                    <tr class="list-item">
                                        <td class="ordem"></td>
                                        <td class="id" style="display:none"></td>

                                        <td class="perm_name"></td>
                                        <td class="module"></td>
                                        <td class="action_name"></td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                @can('permission.edit')

                                                    <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal" data-bs-target="#showModal">
                                                        <i class="bx bx-edit-alt"></i> Editar
                                                    </button>

                                                @endcan

                                                @can('permission.view')

                                                    <button class="btn btn-sm btn-info view-item-btn" data-bs-toggle="modal"
                                                        data-bs-target="#viewModal">
                                                        <i class="ri-eye-line"></i> Ver
                                                    </button>

                                                @endcan

                                                @can('permission.delete')
                                                    <button class="btn btn-sm btn-primary remove-item-btn"
                                                        data-bs-toggle="modal" data-bs-target="#deleteRecordModal">
                                                        <i class="bx bx-trash"></i> Remover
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

    {{-- Modal Permissão (Add/Edit) --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form" id="permissionForm" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="id-field" />

                        <div class="row mb-2">
                            <div class="col-md-12">
                                <label for="name-field" class="form-label">Nome *</label>
                                <input type="text" id="name-field" class="form-control" placeholder="Ex.: categoria.view"
                                    required />
                                <small class="text-muted">Padrão recomendado: <strong>modulo.acao</strong>
                                    (view/create/edit/delete)</small>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary" id="add-btn"
                                data-mode="add">Adicionar</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>


    {{-- Modal Detalhes --}}

    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content border-0">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white"><i class="ri-key-2-line me-1"></i> Detalhes da Permissão</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Nome:</strong>
                            <span id="view-name">-</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Módulo:</strong>
                            <span id="view-module">-</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <strong>Ação:</strong>
                            <span id="view-action">-</span>
                        </li>
                    </ul>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>

            </div>
        </div>
    </div>

    {{-- Delete Modal --}}
    <div class="modal fade zoomIn" id="deleteRecordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#405189,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Eliminar permissão?</h4>
                            <p class="text-muted mx-4 mb-0">Tem certeza que deseja eliminar esta permissão?</p>
                        </div>
                    </div>
                    <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
                        <button type="button" class="btn w-sm btn-light" data-bs-dismiss="modal">Fechar</button>
                        <button type="button" class="btn w-sm btn-danger" id="delete-record">Sim, Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="{{ URL::asset('build/js/patrimonio/acl/permission.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
