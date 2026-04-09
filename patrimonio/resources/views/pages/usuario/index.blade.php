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
            Listar
        @endslot
        @slot('title')
            Usuários
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <h3>Usuários</h3>

            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="usuarioList">

                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                @can('user.create')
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
                            <table class="table align-middle table-nowrap" id="usuarioTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sort" data-sort="ordem">#</th>
                                        <th class="sort" data-sort="user_name">Nome</th>
                                        <th class="sort" data-sort="email">Email</th>
                                        <th class="sort" data-sort="roles">Papéis</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th class="sort" data-sort="action">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="list usuario-list">
                                    <tr class="list-item">
                                        <td class="ordem"></td>
                                        <td class="id" style="display:none"></td>

                                        <td class="user_name"></td>
                                        <td class="email"></td>
                                        <td class="roles"></td>
                                        <td><span class="status"></span></td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                @can('user.edit')
                                                <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal">
                                                    <i class="bx bx-edit-alt"></i> Editar
                                                </button>
                                                @endcan

                                                @can('user.view')
                                                <button class="btn btn-sm btn-info view-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#viewModal">
                                                    <i class="ri-eye-line"></i> Ver
                                                </button>
                                                @endcan

                                                @can('user.delete')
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

    {{-- Modal Usuário (Add/Edit) --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form" id="usuarioForm" autocomplete="off">
                    <div class="modal-body">
                        <input type="hidden" id="id-field" />

                        <div class="alert alert-info py-2">
                            <i class="ri-information-line me-1"></i>
                            Se não informar uma senha, o sistema usará a senha padrão <strong>LGP25</strong>.
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label for="name-field" class="form-label">Nome *</label>
                                <input type="text" id="name-field" class="form-control" placeholder="Nome do usuário" required />
                            </div>

                            <div class="col-md-6">
                                <label for="email-field" class="form-label">Email *</label>
                                <input type="email" id="email-field" class="form-control" placeholder="Email do usuário" required />
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-md-6">
                                <label for="password-field" class="form-label">Senha</label>
                                <input type="password" id="password-field" class="form-control" placeholder="Opcional (mín. 6 caracteres)" />
                            </div>

                            <div class="col-md-6">
                                <label for="status-field" class="form-label">Status *</label>
                                <select id="status-field" class="form-control" required>
                                    <option value="activo">Activo</option>
                                    <option value="inactivo">Inactivo</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-3">

                        <label class="form-label">Papéis/Perfis</label>
                        <div class="row g-2">
                            @foreach ($roles as $role)
                                <div class="col-md-4">
                                    <div class="form-check">
                                        <input class="form-check-input role-checkbox" type="checkbox"
                                            value="{{ $role->name }}" id="role_{{ $role->id }}">
                                        <label class="form-check-label" for="role_{{ $role->id }}">
                                            {{ $role->name }}
                                        </label>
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
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content border-0">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white">
                        <i class="ri-user-3-line me-1"></i> Detalhes do Usuário
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-lg">
                            <div class="avatar-title rounded-circle bg-primary-subtle text-primary fs-20" id="view-initials">U</div>
                        </div>
                        <div>
                            <h5 class="mb-1" id="view-name">-</h5>
                            <div class="text-muted" id="view-email">-</div>
                            <div class="mt-2" id="view-status">-</div>
                        </div>
                    </div>

                    <div class="card border">
                        <div class="card-body p-3">
                            <div class="mb-2">
                                <div class="text-muted small">Papéis</div>
                                <div id="view-roles">-</div>
                            </div>

                            <div class="row g-2 mt-2">
                                <div class="col-6">
                                    <div class="text-muted small">Registado em</div>
                                    <div id="view-created">-</div>
                                </div>
                                <div class="col-6">
                                    <div class="text-muted small">Actualizado em</div>
                                    <div id="view-updated">-</div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    @include('pages.includes.modals.delete')
@endsection

@endsection

@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/patrimonio/usuario/usuario.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
