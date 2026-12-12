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
            Papéis
        @endslot

    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <h3>Papéis</h3>

            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="roleList">

                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                @can('role.create')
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
                            <table class="table align-middle table-nowrap" id="roleTable">

                                <thead class="table-light">

                                    <tr>

                                        <th class="sort" data-sort="ordem">#</th>
                                        <th class="sort" data-sort="role_name">Nome</th>
                                        <th class="sort" data-sort="permissions">Permissões</th>
                                        <th class="sort" data-sort="total">Total</th>
                                        <th class="sort" data-sort="action">Ações</th>

                                    </tr>

                                </thead>

                                <tbody class="list role-list">

                                    <tr class="list-item">

                                        <td class="ordem"></td>
                                        <td class="id" style="display:none"></td>
                                        <td class="role_name"></td>
                                        <td class="permissions"></td>
                                        <td class="total"></td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                @can('role.edit')

                                                <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal">
                                                    <i class="bx bx-edit-alt"></i> Editar
                                                </button>

                                                @endcan

                                                @can('role.view')
                                                
                                                <button class="btn btn-sm btn-info view-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#viewModal">
                                                    <i class="ri-eye-line"></i> Ver
                                                </button>

                                                @endcan

                                                @can('role.delete')
                                                <button class="btn btn-sm btn-primary remove-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#deleteRecordModal">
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
                                <a class="page-item pagination-prev disabled" href="javascript:void(0);">
                                    Previous
                                </a>
                                <ul class="pagination listjs-pagination mb-0"></ul>
                                <a class="page-item pagination-next" href="javascript:void(0);">
                                    Next
                                </a>
                            </div>
                        </div>

                    </div>
                </div><!-- end card-body -->
            </div><!-- end card -->
        </div>
    </div>

    {{-- Modal Papel (Add/Edit) --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                </div>

                <form class="tablelist-form" id="roleForm" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="id-field" />

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label for="name-field" class="form-label">Nome *</label>
                                <input type="text" id="name-field" class="form-control" placeholder="Nome do papel" required />
                                <small class="text-muted">Ex.: funcionario, gestor, auditor, etc.</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pesquisa rápida de permissões</label>
                                <input type="text" id="perm-search" class="form-control" placeholder="Ex.: categoria, compra, .edit ...">
                                <small class="text-muted">Filtra as permissões dentro do modal.</small>
                            </div>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h5 class="mb-0">Permissões do Papel</h5>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="toggleAllPerms">
                                <label class="form-check-label" for="toggleAllPerms">Selecionar tudo</label>
                            </div>
                        </div>

                        <div class="accordion" id="permAccordion">
                            @foreach ($permissionsByModule as $module => $perms)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading_{{ $module }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse_{{ $module }}" aria-expanded="false"
                                            aria-controls="collapse_{{ $module }}">
                                            <span class="text-capitalize">{{ str_replace('-', ' ', $module) }}</span>
                                            <span class="badge bg-light text-dark ms-2">{{ count($perms) }}</span>
                                        </button>
                                    </h2>
                                    <div id="collapse_{{ $module }}" class="accordion-collapse collapse"
                                        aria-labelledby="heading_{{ $module }}" data-bs-parent="#permAccordion">
                                        <div class="accordion-body">

                                            <div class="form-check mb-2">
                                                <input class="form-check-input module-toggle" type="checkbox"
                                                    data-module="{{ $module }}" id="mod_all_{{ $module }}">
                                                <label class="form-check-label" for="mod_all_{{ $module }}">
                                                    Selecionar todas do módulo
                                                </label>
                                            </div>

                                            <div class="row g-2">
                                                @foreach ($perms as $perm)

                                                    @php

                                                        $parts = explode('.', $perm, 2);
                                                        $action = $parts[1] ?? $perm;

                                                        $label = match($action) {
                                                            'view' => 'Ver',
                                                            'create' => 'Criar',
                                                            'edit' => 'Editar',
                                                            'delete' => 'Eliminar',
                                                            default => $action,
                                                        };
                                                    @endphp

                                                    <div class="col-md-3 col-sm-6">
                                                        <div class="form-check">
                                                            <input class="form-check-input perm-checkbox perm-{{ $module }}"
                                                                type="checkbox" value="{{ $perm }}" data-module="{{ $module }}"
                                                                id="perm_{{ md5($perm) }}">
                                                            <label class="form-check-label" for="perm_{{ md5($perm) }}">
                                                                {{ $label }}
                                                                <small class="text-muted d-block">{{ $perm }}</small>
                                                            </label>
                                                        </div>
                                                    </div>

                                                @endforeach
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                            <button type="button" class="btn btn-primary" id="add-btn" data-mode="add">
                                Adicionar
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- Modal Detalhes --}}
    <div class="modal fade" id="viewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white">
                        <i class="ri-shield-user-line me-1"></i> Detalhes do Papel
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <h5 class="mb-1" id="view-name">-</h5>
                    <p class="text-muted mb-3">Permissões atribuídas:</p>

                    <div class="d-flex flex-wrap gap-2" id="view-perms"></div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>Total:</strong> <span id="view-total">0</span>
                    </div>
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
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="btn-close"></button>
                </div>
                <div class="modal-body">
                    <div class="mt-2 text-center">
                        <lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop"
                            colors="primary:#405189,secondary:#f06548" style="width:100px;height:100px"></lord-icon>
                        <div class="mt-4 pt-2 fs-15 mx-4 mx-sm-5">
                            <h4>Eliminar papel?</h4>
                            <p class="text-muted mx-4 mb-0">Tem certeza que deseja eliminar este papel?</p>
                            <p class="text-muted mx-4 mb-0"><small class="text-warning">Os papéis de sistema <strong>SuperAdmin</strong> e <strong>Admin</strong> não podem ser eliminados.</small></p>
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
    <script src="{{ URL::asset('build/js/patrimonio/acl/role.js') }}?v={{ filemtime(public_path('build/js/patrimonio/acl/role.js')) }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
