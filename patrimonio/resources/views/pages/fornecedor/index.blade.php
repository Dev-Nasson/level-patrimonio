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
            Fornecedor
        @endslot
    @endcomponent


    <div class="row">
        <div class="col-lg-12">
            <h3>Fornecedores</h3>
            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="fornecedorList">

                        <div class="row g-4 mb-3">

                            <div class="col-sm-auto">
                                @can('fornecedor.create')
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

                            <table class="table align-middle table-nowrap" id="fornecedorTable">
                                <thead class="table-light">
                                    <tr>

                                        <th class="sort" data-sort="ordem">Nº Ordem</th>

                                        <th class="sort" data-sort="fornecedor_nome">Nome</th>
                                        <th class="sort" data-sort="contacto">Contacto</th>
                                        <th class="sort" data-sort="email">Email</th>
                                        <th class="sort" data-sort="endereco">Endereço</th>
                                        <th class="sort" data-sort="ponto_focal">Ponto Focal</th>
                                        <th class="sort" data-sort="obs">Observações</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th class="sort" data-sort="action">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="list fornecedor-list form-check-all">
                                    <tr class="list-item">
                                        <td class="ordem fw-semibold"></td>
                                        <td class="id" style="display:none"></td>
                                        <td class="fornecedor_nome"></td>
                                        <td class="contacto"></td>
                                        <td class="email"></td>
                                        <td class="endereco"></td>
                                        <td class="ponto_focal"></td>
                                        <td class="obs"></td>
                                        <td><span class="status"></span></td>
                                        <td>

                                               @can('fornecedor.delete')

                                            <button class="btn btn-sm btn-primary remove-item-btn" data-bs-toggle="modal"
                                                data-bs-target="#deleteRecordModal">
                                                <i class="bx bx-trash"></i>
                                            </button>

                                            @endcan

                                            @can('fornecedor.edit')

                                            <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal"
                                                data-bs-target="#showModal">
                                                <i class="bx bx-edit-alt"></i>
                                            </button>

                                            @endcan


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
                </div>
            </div>
        </div>
    </div>



    {{-- Modal Fornecedor --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form" id="fornecedorForm" autocomplete="off">
                    <div class="modal-body">
                        <div class="mb-3" id="modal-id" style="display: none;">
                            <label for="id-field" class="form-label">ID</label>
                            <input type="text" id="id-field" class="form-control" placeholder="ID" readonly />
                        </div>

                        <div class="row mb-2">

                            <div class="col-md-6">
                                <div>
                                    <label for="nome-field" class="form-label">Nome</label>
                                    <input type="text" id="nome-field" class="form-control" placeholder="Nome"
                                        required />
                                    <div class="invalid-feedback">Insira o nome do fornecedor.</div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div>
                                    <label for="contacto-field" class="form-label">Contacto</label>
                                    <input type="text" id="contacto-field" class="form-control"
                                        placeholder="Contacto" required />
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2 ">

                            <div class="col-md-6">
                                <div>
                                    <label for="email-field" class="form-label">Email</label>
                                    <input type="email" id="email-field" class="form-control" placeholder="Email"
                                        required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div>
                                    <label for="endereco-field" class="form-label">Endereço</label>
                                    <input type="text" id="endereco-field" class="form-control"
                                        placeholder="Endereço" required />
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div>
                                    <label for="ponto_focal-field" class="form-label"> Nome do Usuário  </label>
                                    <input type="text" id="ponto_focal-field" class="form-control"
                                        placeholder="Endidade: ex: Director,Dono etc." required />
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div>
                                    <label for="status-field" class="form-label">Status</label>
                                    <select class="form-control" data-trigger name="status-field" id="status-field"
                                        required>
                                        <option value="">Selecione o status</option>
                                        <option value="Active">Activo</option>
                                        <option value="Block">Inativo</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="add-btn"
                                data-mode="add">Adicionar</button>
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

<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
<script src="{{ URL::asset('build/js/patrimonio/fornecedor/fornecedor.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>

@endsection
