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
@endsection

@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Listar
        @endslot
        @slot('title')
            Adicionar Activo
        @endslot
    @endcomponent

    <div class="row">

        <div class="alerta-pai">

            <div class="alerta_notificacao">
                <span class="spinner"></span>
            </div>

        </div>

        <div class="container-fluid p-4">

            <div class="row g-3">

                <!-- FORMULÁRIO PRINCIPAL -->
                <div class="col-lg-9">

                    <form id="formInventario" method="POST" action="{{ route('ativos.store') }}"
                        enctype="multipart/form-data" class="needs-validation" novalidate>

                        @csrf

                        <!-- Alert para mensagens -->
                        <div id="alertMessage" class="alert d-none mb-3"></div>

                        <!-- INFORMAÇÕES DO ATIVO -->
                        <div class="card mb-4 shadow-sm">

                            <div class="card-header fw-bold">
                                Informações do Activo
                            </div>

                            <div class="card-body">

                                <div class="row g-4">

                                    <div class="col-md-4">
                                        <label class="form-label">Etiqueta*</label>
                                        <input type="text" name="etiqueta" class="form-control" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Descrição*</label>
                                        <input type="text" name="descricao" class="form-control" required>
                                    </div>

                                    <!-- Nível de Utilização -->
                                    <div class="col-md-4">
                                        <label class="form-label">Nível de Utilização *</label>
                                        <select class="form-select" name="nivel" required>
                                            <option value="">Selecione</option>
                                            <option>Alto</option>
                                            <option>Médio</option>
                                            <option>Baixo</option>
                                        </select>
                                    </div>

                                    <!-- CATEGORIA -->
                                    <div class="col-md-3">
                                        <label class="form-label"> Categoria *</label>
                                        <select class="form-select js-remote-select2" name="categoria_id" id="categoria_id"
                                            data-select2-resource="categorias" data-placeholder="Selecione uma categoria" required>
                                            <option value="">Selecione uma categoria</option>
                                        </select>
                                    </div>

                                    <!-- SUBCATEGORIA -->
                                    <div class="col-md-3">
                                        <label class="form-label">Subcategoria</label>
                                        <select class="form-select js-remote-select2" name="subcategoria_id" id="subcategoria_id"
                                            data-select2-resource="subcategorias" data-depends-on="#categoria_id"
                                            data-depends-param="categoria_id" data-placeholder="Selecione uma subcategoria" disabled>
                                            <option value="">Selecione primeiro uma categoria</option>
                                        </select>
                                        <div class="form-text text-muted d-none" id="loadingSubcategorias">
                                            <span class="spinner-border spinner-border-sm"></span> Carregando...
                                        </div>
                                    </div>


                                    <!-- MARCA -->
                                    <div class="col-md-3">
                                        <label class="form-label">Marca *</label>
                                        <select class="form-select js-remote-select2" name="marca_id" id="marca_id"
                                            data-select2-resource="marcas" data-depends-on="#categoria_id"
                                            data-depends-param="categoria_id" data-placeholder="Selecione uma marca" required disabled>
                                            <option value="">Selecione primeiro uma categoria</option>
                                        </select>
                                    </div>


                                    <!-- MODELO -->
                                    <div class="col-md-3">
                                        <label class="form-label">Modelo *</label>
                                        <select class="form-select js-remote-select2" name="modelo_id" id="modelo_id"
                                            data-select2-resource="modelos" data-depends-on="#marca_id"
                                            data-depends-param="marca_id" data-placeholder="Selecione um modelo" required disabled>
                                            <option value=""> Selecione primeiro uma marca </option>
                                        </select>
                                        <div class="form-text text-muted d-none" id="loadingModelos">
                                            <span class="spinner-border spinner-border-sm"></span> Carregando...
                                        </div>
                                    </div>

                                    <!-- Responsável -->
                                    <div class="col-md-5">
                                        <label class="form-label"> Responsável *</label>
                                        <select class="form-select js-remote-select2" name="user_id"
                                            data-select2-resource="responsaveis" data-placeholder="-- Selecione --" required>
                                            <option value=""> -- Selecione -- </option>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label"> Área *</label>
                                        <select class="form-select js-remote-select2" name="area_id"
                                            data-select2-resource="areas-polo" data-placeholder="Selecione uma área" required>
                                            <option value="">Selecione</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label"> Fornecedor *</label>
                                        <select class="form-select js-remote-select2" name="fornecedor_id"
                                            data-select2-resource="fornecedores" data-placeholder="Selecione um fornecedor">
                                            <option value="">Selecione</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valor de Aquisição *</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" name="valor_aquisicao" class="form-control"
                                                required>
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-4">
                                        <label class="form-label">Vida Útil</label>
                                        <input type="text" name="vida_util" class="form-control"
                                            placeholder="Ex: 3 anos">
                                    </div> --}}

                                    <div class="col-md-4">
                                        <label class="form-label">Data de Aquisição *</label>
                                        <input type="date" name="data_aquisicao" id="data_aquisicao"
                                            class="form-control" value="{{ now()->toDateString() }}" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Vida Útil (anos) *</label>
                                        <input type="number" min="1" name="vida_util_anos" id="vida_util_anos"
                                            class="form-control" placeholder="Ex: 5" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valor Residual (opcional)</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" name="valor_residual"
                                                id="valor_residual" class="form-control" value="0">
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Regime de Amortização *</label>
                                        <select class="form-select" name="regime_amortizacao" id="regime_amortizacao"
                                            required>
                                            @foreach (\App\Models\Ativo::regimesAmortizacaoOptions() as $value => $label)
                                                <option value="{{ $value }}" @selected(old('regime_amortizacao', \App\Models\Ativo::REGIME_NORMAL) === $value)>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <input type="hidden" name="metodo_depreciacao" value="linear">

                                    {{-- Previsualização --}}
                                    {{-- <div class="col-md-3">
                                        <label class="form-label">Taxa Normal</label>
                                        <div class="input-group">
                                            <input type="text" id="taxa_normal_preview" class="form-control"
                                                readonly>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div> --}}

                                    <div class="col-md-3">
                                        <label class="form-label">Taxa Aplicada</label>
                                        <div class="input-group">
                                            <input type="text" id="taxa_amortizacao_preview" class="form-control"
                                                readonly>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label">Quota Anual</label>
                                        <div class="input-group">
                                            <input type="text" id="quota_anual_preview" class="form-control" readonly>
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>


                                    <div class="col-md-3">
                                        <label class="form-label">Valor Atual (estimado)</label>
                                        <div class="input-group">
                                            <input type="text" id="valor_atual_preview" class="form-control" readonly>
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>


                                    <div
                                        style=" width:97%; border:2px dotted #ebebeb; margin-left:17px; background: #fbfbfb; border-radius:10px; ">

                                        <div class="row mt-2 ">

                                            <div class="col-md-6 ml-2 ">
                                                <label class="form-label">Arquivo Fotográfico</label><br>
                                                <label for="arquivo_fotografico"
                                                    class="btn btn-default btn-sm text-white "
                                                    style="background:#1f2c3e;">
                                                    <i class="bx bx-image-add"></i> Anexar Fotos
                                                </label>

                                                <input type="file" name="arquivo_fotografico" id="arquivo_fotografico"
                                                    accept="image/*" hidden>
                                                <div id="previewImagem" class="mt-2 w-100 "></div>

                                            </div>

                                            <div class="col-md-5">
                                                <label class="form-label">Documentos Relacionados</label><br>
                                                <label for="documentos_relacionados"
                                                    class="btn btn-default btn-sm  text-white "
                                                    style="background:#1f2c3e;">
                                                    <i class="bx bxs-file-doc"></i> Anexar Documentos
                                                </label>

                                                <input type="file" name="documentos_relacionados[]"
                                                    id="documentos_relacionados" multiple hidden>

                                                <div id="previewDocumentos" class="mt-2"></div>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        @include('pages.inventario.partials.dados-especificos', ['dadosEspecificos' => []])

                        <!-- GESTÃO DE MANUTENÇÃO -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header fw-bold">
                                Gestão de Manutenção
                            </div>

                            <div class="card-body">
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label">Estado</label>
                                        <select class="form-select" name="estado">
                                            <option value="Operacional" selected>Operacional</option>
                                            <option value="Em Manutenção">Em Manutenção</option>
                                            <option value="Inativo">Inativo</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Intervalo de Manutenção</label>
                                        <div class="input-group">
                                            <input type="number" name="intervalo_manutencao" class="form-control"
                                                placeholder="exe: 2 meses">
                                            <select class="form-select" name="intervalo_tipo">
                                                <option value="meses" selected>meses</option>
                                                <option value="anos">anos</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Próxima Manutenção</label>
                                        <input type="date" name="proxima_manutencao" class="form-control">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Manutenção Racionalizável?</label><br>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="manutencao_racionalizavel" value="1" checked>
                                            <label class="form-check-label">Sim</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="radio"
                                                name="manutencao_racionalizavel" value="0">
                                            <label class="form-check-label">Não</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Observações</label>
                                        <textarea class="form-control" name="observacoes" rows="2"></textarea>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <div class="barra_cadastro">

                            <!-- BOTÕES -->
                            <div class="d-flex justify-content-end gap-2">

                                <button type="submit" class="btn btn-primary" id="btnSalvar">
                                    <span class="spinner-border spinner-border-sm d-none" id="loadingSave"></span>
                                    Adicionar
                                </button>

                                <a href=" {{ route('ativos.index') }} " class="btn px-4"
                                    style="background-color:#ebebeb;">
                                    Listar
                                </a>

                            </div>

                        </div>

                    </form>
                </div>

                <!-- FUNÇÕES RÁPIDAS -->
                <div class="col-lg-3">

                    <div class="card shadow-sm">
                        <div class="card-header fw-bold">
                            Funções Rápidas
                        </div>

                        <div class="card-body d-grid gap-2">

                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#showModal"
                                onclick="abrirModal('categoria')">
                                <i class="ri-folder-line me-1"></i> Nova Categoria
                            </button>

                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#showModal"
                                onclick="abrirModal('subcategoria')">
                                <i class="ri-folder-open-line me-1"></i> Nova Subcategoria
                            </button>

                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#showModal"
                                onclick="abrirModal('marca')">
                                <i class="ri-price-tag-3-line me-1"></i> Nova Marca
                            </button>

                            <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#showModal"
                                onclick="abrirModal('modelo')">
                                <i class="ri-puzzle-line me-1"></i> Novo Modelo
                            </button>


                        </div>
                    </div>

                </div>

            </div>


        </div>
    </div>

    {{-- Modal Padrão --}}

    <div class="modal fade" id="showModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content">

                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="modalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="formGenerico">

                    <div class="modal-body">

                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <!-- CAMPO CATEGORIA -->
                        <div class="mb-3 d-none" id="campoCategoria">
                            <label class="form-label">Categoria</label>
                            <select name="categoria_id" class="form-select js-remote-select2"
                                data-select2-resource="categorias" data-placeholder="Selecione uma categoria">
                                <option value="">Selecione</option>
                            </select>
                        </div>

                        <!-- CAMPO MARCA -->
                        <div class="mb-3 d-none" id="campoMarca">
                            <label class="form-label">Marca</label>
                            <select name="marca_id" class="form-select js-remote-select2"
                                data-select2-resource="marcas" data-placeholder="Selecione uma marca">
                                <option value="">Selecione</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">Selecione</option>
                                <option value="Active">Activo</option>
                                <option value="Block">Inativo</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-light" data-bs-dismiss="modal"> Cancelar </button>
                        <button type="submit" class="btn btn-primary"> Salvar </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection

@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.js/list.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/list.pagination.js/list.pagination.min.js') }}"></script>
<!-- listjs init -->
<script src="{{ URL::asset('build/js/patrimonio/inventario/ativo-specific-fields.js') }}"></script>
<script src="{{ URL::asset('build/js/patrimonio/inventario/inventario.js') }}"></script>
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
