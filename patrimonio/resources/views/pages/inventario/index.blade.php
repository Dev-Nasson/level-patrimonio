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

    <style>

        #ativoTable td.descricao {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            min-width: 280px;
            max-width: 420px;
            line-height: 1.45;
        }

    </style>

@endsection

@section('content')

    @component('components.breadcrumb')
        @slot('li_1')
            Listar
        @endslot
        @slot('title')
            Activos
        @endslot
    @endcomponent

    @if (session('success'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                Swal.fire({
                    icon: "success",
                    title: "Sucesso!",
                    text: "{{ session('success') }}",
                    confirmButtonColor: "#1f2c3e",
                    timer: 2000,
                    showConfirmButton: false
                });

            });
        </script>

        @if (session('success'))
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: "success",
                        title: "Sucesso!",
                        text: "{{ session('success') }}",
                        confirmButtonColor: "#1f2c3e",
                        timer: 2000,
                        showConfirmButton: false
                    });
                });
            </script>
        @endif
    @endif

    <div class="row">

        <div class="col-lg-12">

            <div class="row align-items-center mb-3">

                <!-- 🔹 Botão à esquerda -->
                <div class="col-auto">
                    @can('ativo.create')
                    <a href="{{ route('ativos.create') }} ">
                        <button type="button" class="btn btn-primary px-4 py-2" id="create-btn">
                            <i class="ri-add-line align-bottom me-1"></i>
                            Adicionar
                        </button>
                    </a>
                    @endcan
                </div>

                <!-- 🔹 Cards à direita (com ícones específicos) -->
                <div class="col d-flex justify-content-end gap-3 flex-wrap">

                    <!-- Total de Activos -->
                    <div class="kpi-card kpi-indigo">
                        <div class="kpi-head">
                            <span class="kpi-icon"><i class="ri-stack-line"></i></span>
                            <p class="kpi-title mb-0">Total de Activos</p>
                        </div>
                        <div class="kpi-value" id="totalAtivos">0</div>
                    </div>

                    <!-- Valor patrimonial atual -->
                    <div class="kpi-card kpi-cyan">
                        <div class="kpi-head">
                            <span class="kpi-icon"><i class="ri-money-dollar-circle-line"></i></span>
                            <p class="kpi-title mb-0">Valor Patrimonial Atual</p>
                        </div>
                        <div class="kpi-value" id="valorTotal">0</div>
                    </div>

                    <!-- Activos Operacionais -->
                    <div class="kpi-card kpi-violet">
                        <div class="kpi-head">
                            <span class="kpi-icon"><i class="ri-settings-3-line"></i></span>
                            <p class="kpi-title mb-0">Activos Operacionais</p>
                        </div>
                        <div class="kpi-value" id="operacionais">0</div>
                    </div>

                    <!-- Activos Inativos -->
                    <div class="kpi-card kpi-rose">
                        <div class="kpi-head">
                            <span class="kpi-icon"><i class="ri-close-circle-line"></i></span>
                            <p class="kpi-title mb-0">Activos Inativos</p>
                        </div>
                        <div class="kpi-value" id="inativos">0</div>
                    </div>

                    {{-- <button type="button" class="btn btn-default px-4 py-2 text-dark mt-3 "
                    style="height:40px; border-radius:60px; height:80px; background-color:#ebebeb; ">
                    Ver mais </button> --}}

                    <button type="button" class="btn btn-default px-4 py-2 text-dark mt-3"
                        style="border-radius:60px; height:80px; background-color:#ebebeb;" data-bs-toggle="modal"
                        data-bs-target="#modalEstatisticas">
                        Ver mais
                    </button>

                </div>

            </div>

            <div class="card">
                <div class="card-body">

                    <div class="listjs-table" id="ativoList">

                        <div class="row g-3 mb-3 align-items-end">

                            <!-- Container dos filtros  -->
                            <div class="col d-flex justify-content-end gap-3">

                                <!-- Categoria -->
                                <div style="width: 150px;">
                                    <label class="form-label">Categoria</label>
                                    <select class="form-select" id="filterCategoria">
                                        <option value="">Todas</option>
                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->id }}">{{ $categoria->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Área -->
                                <div style="width: 150px;">
                                    <label class="form-label">Área</label>
                                    <select class="form-select" id="filterArea">
                                        <option value="">Todas</option>
                                        @foreach ($areas as $area)
                                            <option value="{{ $area->id }}">
                                                {{ $area->name }}{{ $area->polo ? ' - ' . $area->polo->name : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Estado -->
                                <div style="width: 150px;">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" id="filterEstado">
                                        <option value="">Todos</option>
                                        <option value="Operacional">Operacional</option>
                                        <option value="Em Manutenção">Em Manutenção</option>
                                        <option value="Inativo">Inativo</option>
                                    </select>
                                </div>

                                <!-- Marca -->
                                <div style="width: 150px;">
                                    <label class="form-label">Marca</label>
                                    <select class="form-select" id="filterMarca">
                                        <option value="">Todas</option>
                                        @foreach ($marcas as $marca)
                                            <option value="{{ $marca->id }}">{{ $marca->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Responsável -->
                                <div style="width: 150px;">
                                    <label class="form-label">Responsável</label>
                                    <select class="form-select" id="filterResponsavel">
                                        <option value="">Todos</option>
                                        @foreach ($responsaveis as $resp)
                                            <option value="{{ $resp->id }}">{{ $resp->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Pesquisar -->
                                <div style="width:250px;">
                                    <label class="form-label">Pesquisar</label>
                                    <div class="position-relative">
                                        <input type="text" id="filterSearch" class="form-control"
                                            placeholder="Pesquisar...">
                                        <i
                                            class="ri-search-line position-absolute top-50 end-0 translate-middle-y me-3"></i>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <div class="table-responsive table-card mt-3 mb-1">

                            <table class="table align-middle table-nowrap" id="ativoTable">

                                <thead class="table-light">

                                    <tr>

                                        {{-- <th style="width:50px;">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="checkAll">
                                            </div>
                                        </th> --}}
                                        <th class="sort" data-sort="id">ID</th>
                                        <th class="sort" data-sort="imagem">Imagem</th>
                                        <th class="sort" data-sort="etiqueta">Etiqueta</th>
                                        <th class="sort" data-sort="descricao">Descrição</th>
                                        <th class="sort" data-sort="categoria">Categoria</th>
                                        <th class="sort" data-sort="marca">Marca</th>
                                        <th class="sort" data-sort="area">Área</th>
                                        <th class="sort" data-sort="responsavel">Responsável</th>
                                        <th class="sort" data-sort="estado">Estado</th>
                                        <th style="width:150px;"data-sort="action">Ações</th>
                                    </tr>

                                </thead>

                                <tbody class="list ativo-list form-check-all">
                                    <tr>

                                        {{-- <td>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox">
                                            </div>
                                        </td> --}}
                                        <td class="id"></td>
                                        <td class="imagem"></td>
                                        <td class="etiqueta"></td>
                                        <td class="descricao"></td>
                                        <td class="categoria"></td>
                                        <td class="marca"></td>
                                        <td class="area"></td>
                                        <td class="responsavel"></td>
                                        <td class="estado"></td>
                                        <!--MUITO IMPORTANTE-->
                                        <td class="action"></td>
                                    </tr>
                                </tbody>

                            </table>

                            @include('pages.includes.notfound')
                        </div>

                        <!-- PAGINAÇÃO -->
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
            </div><!-- end col -->
        </div>
    </div>


    <!-- ================= MODAL ESTATÍSTICAS ================= -->
    <div class="modal fade" id="modalEstatisticas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">
                        Estatística completa da taxa da Amortização dos activos
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="row g-4">
                        <div class="col-md-3 col-xl">
                            <div class="mort-card mort-soft-mint">
                                <div class="mort-head">
                                    <span class="mort-icon">
                                        <i class="ri-money-dollar-circle-line"></i>
                                    </span>
                                    <p class="mort-title mb-0">Valor de Aquisição</p>
                                </div>
                                <div class="mort-value" id="valorAquisicaoTotal" style="font-size:18px">0</div>
                            </div>
                        </div>

                        <div class="col-md-3 col-xl">
                            <div class="mort-card mort-soft-sky">
                                <div class="mort-head">
                                    <span class="mort-icon">
                                        <i class="ri-exchange-dollar-line"></i>
                                    </span>
                                    <p class="mort-title mb-0">Valor Total Atual</p>
                                </div>
                                <div class="mort-value" id="valorTotalAtual" style="font-size:18px">0</div>
                            </div>
                        </div>

                        <div class="col-md-3 col-xl">
                            <div class="mort-card mort-soft-peach">
                                <div class="mort-head">
                                    <span class="mort-icon">
                                        <i class="ri-line-chart-line"></i>
                                    </span>
                                    <p class="mort-title mb-0">Depreciação Total</p>
                                </div>
                                <div class="mort-value" id="depreciacaoTotal" style="font-size:18px">0</div>
                            </div>
                        </div>

                        <div class="col-md-3 col-xl">
                            <div class="mort-card mort-soft-lavender">
                                <div class="mort-head">
                                    <span class="mort-icon">
                                        <i class="ri-percent-line"></i>
                                    </span>
                                    <p class="mort-title mb-0">% Depreciado</p>
                                </div>
                                <div class="mort-value" id="percentDepreciado" style="font-size:18px">0%</div>
                            </div>
                        </div>

                        <div class="col-md-3 col-xl">
                            <div class="mort-card mort-soft-mint">
                                <div class="mort-head">
                                    <span class="mort-icon">
                                        <i class="ri-timer-line"></i>
                                    </span>
                                    <p class="mort-title mb-0">Activos Amortizados</p>
                                </div>
                                <div class="mort-value" id="ativosAmortizados" style="font-size:18px">0</div>
                            </div>
                        </div>

                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Fechar
                    </button>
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
<!-- listjs init -->
<script src="{{ URL::asset('build/js/patrimonio/inventario/listar.js') }}"></script>
<script src="{{ URL::asset('build/libs/sweetalert2/sweetalert2.min.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
@endsection
