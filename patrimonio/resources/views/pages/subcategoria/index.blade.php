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
@endsection

@section('content')

    @component('components.breadcrumb')
        @slot('li_1')
            Subcategoria
        @endslot

        @slot('title')
            Subcategoria
        @endslot

    @endcomponent

    <div class="row">
        <div class="col-lg-12">

                        <h3>Subcategorias</h3>

            <div class="card">

                {{-- <div class="card-header">
                    <h4 class="card-title mb-0"> Adicionar subcategoria </h4>
                </div> --}}

                <div class="card-body">
                    <div class="listjs-table" id="customerList">

                        <div class="row g-4 mb-3">

                            <div class="col-sm-auto">
                                <div>
                                    @can('subcategoria.create')
                                    <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModal">
                                        <i class="ri-add-line align-bottom me-1"></i>
                                        Adicionar
                                    </button>
                                    @endcan
                                </div>

                            </div>

                            <div class="col-sm">
                                <div class="d-flex justify-content-sm-end">

                                    <div class="search-box ms-2">

                                        <input type="text" class="form-control search" placeholder="Pesquisar...">
                                        <i class="ri-search-line search-icon"></i>

                                    </div>

                                    <!-- BOTÃO -->
                                    {{-- <button type="button" class="btn btn-primary ms-2 ">
                                        <i class="ri-equalizer-fill"></i>
                                        Filtrar
                                    </button> --}}
                                </div>
                            </div>

                        </div>


                        <div class="table-responsive table-card mt-3 mb-1">

                            <table class="table align-middle table-nowrap" id="customerTable">

                                <thead class="table-light">
                                    <tr>
                                        <th class="sort" data-sort="ordem" style="width: 90px;">Nº Ordem</th>
                                        <th class="sort" data-sort="customer_name">Nome</th>

                                        <th class="sort" data-sort="status"> Status</th>
                                        <th class="sort" data-sort="action">Acções</th>
                                    </tr>
                                </thead>

                                <tbody class="list form-check-all">

                                    <tr class="list-item">
                                        <td class="ordem fw-semibold"></td>

                                        <td class="id d-none"></td>
                                        <td class="categoria_id d-none"></td>
                                        <td class="categoria_nome d-none"></td>

                                        <td class="customer_name"></td>

                                        <td>
                                            <span class="status"></span>
                                        </td>

                                        <td>
                                            @can('subcategoria.edit')
                                            <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal"
                                                data-bs-target="#showModal">
                                                <i class="bx bx-edit-alt"></i>
                                                Editar
                                            </button>
                                            @endcan

                                            @can('subcategoria.delete')
                                            <button class="btn btn-sm btn-primary remove-item-btn" data-bs-toggle="modal"
                                                data-bs-target="#deleteRecordModal">
                                                <i class="bx bx-trash"></i>
                                                Remover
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
                </div><!-- end card -->
            </div>
            <!-- end col -->
        </div>
        <!-- end col -->
    </div>
    <!-- end row -->

    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">

       <div class="modal-content" style="border: none;">

                <div class="modal-header p-3" style="background:#1f2c3e;">

                    <h5 class="modal-title text-white " id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                {{-- <form class="tablelist-form" autocomplete="off"> --}}
                <form class="tablelist-form" id="subcategoriaForm" autocomplete="off">

                    <div class="modal-body">

                        <div class="mb-3" id="modal-id" style="display: none;">
                            <label for="id-field" class="form-label">ID</label>
                            <input type="text" id="id-field" class="form-control" placeholder="ID" readonly />
                        </div>

                        <div class="row">

                            <div class="col-md-12">

                                <div>
                                    <label for="customername-field" class="form-label">Nome</label>
                                    <input type="text" id="customername-field" class="form-control" placeholder=""
                                        required />
                                    <div class="invalid-feedback">Insere a subcategoria .</div>
                                </div>

                            </div>

                            <div class="col-lg-6 mt-2">
                                <label for="categoria-field" class="form-label">Categoria</label>
                                <select name="categoria_id" id="categoria-field"
                                    class="js-remote-select2 form-select" data-select2-resource="categorias"
                                    data-placeholder="-- Selecione --" required>
                                    <option value="">-- Selecione --</option>
                                </select>
                                <div class="invalid-feedback">Selecione a categoria.</div>
                            </div>

                            <div class="col-md-6  mt-2">

                                <div>
                                    <label for="status-field" class="form-label">Status</label>
                                    <select class="js-example-basic-single form-select" name="status-field" id="status-field"
                                        required>
                                        <option value="">-- Selecione --</option>
                                        <option value="Active">Activo</option>
                                        <option value="Block">Inativo</option>
                                    </select>
                                    <div class="invalid-feedback">Selecione o status.</div>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="add-btn" data-mode="add">
                                Adicionar
                            </button>

                            {{-- <button type="button" class="btn btn-success" id="add-btn">Adicionar</button> --}}
                            {{-- <button type="button" class="btn btn-success" id="edit-btn">Atualizar</button> --}}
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
<script src="{{ URL::asset('build/js/patrimonio/subcategoria/subcategoria.js') }}"></script>

<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>
<script>
    $(function() {
        const $modal = $('#showModal');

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

<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
