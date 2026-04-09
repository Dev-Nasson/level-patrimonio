<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.two-column'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.list-js'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?>
            Listar
        <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?>
            Editar Activo
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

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

                    <form method="POST" action="<?php echo e(route('ativos.update', $ativo)); ?>" enctype="multipart/form-data"
                        id="editForm" data-subcategoria="<?php echo e($ativo->subcategoria_id); ?>"
                        data-modelo="<?php echo e($ativo->modelo_id); ?>" class="needs-validation" novalidate>

                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <!-- Alert para mensagens -->
                        <div id="alertMessage" class="alert d-none mb-3"></div>

                        <!-- INFORMAÇÕES DO ATIVO -->
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header fw-bold">
                                Informações do Ativo
                            </div>

                            <div class="card-body">

                                <div class="row g-4">

                                    <div class="col-md-4">
                                        <label class="form-label"> Etiqueta *</label>
                                        
                                        <input type="text" name="etiqueta" class="form-control"
                                            value="<?php echo e(old('etiqueta', $ativo->etiqueta)); ?>">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label"> Descrição *</label>
                                        
                                        <input type="text" name="descricao" class="form-control"
                                            value="<?php echo e(old('descricao', $ativo->descricao)); ?>" required>
                                    </div>

                                    <!-- Nível de Utilização  -->
                                    <div class="col-md-4">
                                        <label class="form-label">Nível de Utilização *</label>
                                        <select class="form-select" name="nivel" required>
                                            <option value="">Selecione</option>
                                            <option value="Alto"
                                                <?php echo e(old('nivel', $ativo->nivel) == 'Alto' ? 'selected' : ''); ?>>Alto</option>
                                            <option value="Médio"
                                                <?php echo e(old('nivel', $ativo->nivel) == 'Médio' ? 'selected' : ''); ?>>Médio
                                            </option>
                                            <option value="Baixo"
                                                <?php echo e(old('nivel', $ativo->nivel) == 'Baixo' ? 'selected' : ''); ?>>Baixo
                                            </option>
                                        </select>

                                    </div>


                                    <!-- CATEGORIA -->
                                    <div class="col-md-3">
                                        <label class="form-label">Categoria *</label>
                                        <select name="categoria_id" class="form-select" id="categoria_id" required>
                                            <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($categoria->id); ?>"
                                                    <?php echo e($ativo->categoria_id == $categoria->id ? 'selected' : ''); ?> data-profile-key="<?php echo e(\App\Support\AtivoProfile::profileKeyForCategoria($categoria)); ?>">
                                                    <?php echo e($categoria->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                    </div>

                                    <!-- SUBCATEGORIA  -->
                                    <div class="col-md-3">
                                        <label class="form-label">Subcategoria</label>

                                        

                                        <select class="form-select" name="subcategoria_id" id="subcategoria_id">
                                            <option value=""> Selecione </option>

                                            <?php $__currentLoopData = $subcategorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($sub->id); ?>"
                                                    <?php echo e(old('subcategoria_id', $ativo->subcategoria_id) == $sub->id ? 'selected' : ''); ?>>
                                                    <?php echo e($sub->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>


                                        <div class="form-text text-muted d-none" id="loadingSubcategorias">
                                            <span class="spinner-border spinner-border-sm"></span> Carregando...
                                        </div>
                                    </div>

                                    <!-- MARCA -->
                                    <div class="col-md-3">
                                        <label class="form-label">Marca *</label>
                                        <select class="form-select" name="marca_id" id="marca_id" required>
                                            <option value="">Selecione uma marca</option>
                                            <?php $__currentLoopData = $marcas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $marca): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($marca->id); ?>"
                                                    <?php echo e($ativo->marca_id == $marca->id ? 'selected' : ''); ?>>
                                                    <?php echo e($marca->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <!-- MODELO -->
                                    <div class="col-md-3">
                                        <label class="form-label">Modelo *</label>

                                        
                                        

                                        <select class="form-select" name="modelo_id" id="modelo_id">

                                            <option value="">Selecione</option>

                                            <?php $__currentLoopData = $modelos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $modelo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($modelo->id); ?>"
                                                    <?php echo e(old('modelo_id', $ativo->modelo_id) == $modelo->id ? 'selected' : ''); ?>>
                                                    <?php echo e($modelo->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>


                                        <div class="form-text text-muted d-none" id="loadingModelos">
                                            <span class="spinner-border spinner-border-sm"></span> Carregando...
                                        </div>
                                    </div>

                                    <div class="col-md-5">
                                        <label class="form-label">Responsável * </label>
                                        <select class="form-select" name="user_id" required>
                                            <option value="">Selecione</option>
                                            <?php $__currentLoopData = $responsaveis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $responsavel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($responsavel->id); ?>"
                                                    <?php echo e($ativo->user_id == $responsavel->id ? 'selected' : ''); ?>>
                                                    <?php echo e($responsavel->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label"> Área *</label>
                                        <select class="form-select" name="area_id" required>
                                            <option value="">Selecione</option>
                                            <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($area->id); ?>"
                                                    <?php echo e($ativo->area_id == $area->id ? 'selected' : ''); ?>>
                                                    <?php echo e($area->name); ?><?php echo e($area->polo ? ' - ' . $area->polo->name : ''); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label"> Fornecedor *</label>
                                        <select class="form-select" name="fornecedor_id">
                                            <option value="">Selecione</option>
                                            <?php $__currentLoopData = $fornecedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fornece): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($fornece->id); ?>"
                                                    <?php echo e($ativo->fornecedor_id == $fornece->id ? 'selected' : ''); ?>>
                                                    <?php echo e($fornece->nome); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valor de Aquisição *</label>
                                        <div class="input-group">

                                            
                                            <input type="number" step="0.01" name="valor_aquisicao"
                                                class="form-control"
                                                value="<?php echo e(old('valor_aquisicao', $ativo->valor_aquisicao)); ?>" required>


                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>

                                    


                                    
                                    <div class="col-md-4">
                                        <label class="form-label">Data de Aquisição *</label>
                                        <input type="date" name="data_aquisicao" id="data_aquisicao"
                                            class="form-control"
                                            value="<?php echo e(old('data_aquisicao', optional($ativo->data_aquisicao)->format('Y-m-d') ?? now()->toDateString())); ?>"
                                            required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Vida Útil (anos) *</label>
                                        <input type="number" min="1" name="vida_util_anos" id="vida_util_anos"
                                            class="form-control"
                                            value="<?php echo e(old('vida_util_anos', $ativo->vida_util_anos ?? 1)); ?>" required>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valor Residual (opcional)</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" name="valor_residual"
                                                id="valor_residual" class="form-control"
                                                value="<?php echo e(old('valor_residual', $ativo->valor_residual ?? 0)); ?>">
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>

                                    <input type="hidden" name="metodo_depreciacao" value="linear">

                                    
                                    <div class="col-md-4">
                                        <label class="form-label">Taxa de Amortização</label>
                                        <div class="input-group">
                                            <input type="text" id="taxa_amortizacao_preview" class="form-control"
                                                value="<?php echo e(number_format((float) ($ativo->taxa_amortizacao ?? 0), 2, '.', '')); ?>"
                                                readonly>
                                            <span class="input-group-text">%</span>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Quota Anual (linear)</label>
                                        <div class="input-group">
                                            <input type="text" id="quota_anual_preview" class="form-control" readonly>
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Valor Atual (estimado)</label>
                                        <div class="input-group">
                                            <input type="text" id="valor_atual_preview" class="form-control"
                                                value="<?php echo e(number_format((float) ($ativo->valor_atual ?? 0), 2, '.', '')); ?>"
                                                readonly>
                                            <span class="input-group-text">Kz</span>
                                        </div>
                                    </div>

                                    <div
                                        style=" width:97%; border:2px dotted #ebebeb; margin-left:17px; padding-bottom:10px; background: #fbfbfb; border-radius:10px; ">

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

                                                <?php if($ativo->arquivo_fotografico): ?>
                                                    <img src="<?php echo e(asset('storage/' . $ativo->arquivo_fotografico)); ?>"
                                                        width="120" style="border-radius:10px;">
                                                <?php endif; ?>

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

                        <?php echo $__env->make('pages.inventario.partials.dados-especificos', ['dadosEspecificos' => old('dados_especificos', $ativo->dados_especificos ?? [])], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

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
                                            <option value="Operacional"
                                                <?php echo e(old('estado', $ativo->estado) == 'Operacional' ? 'selected' : ''); ?>>
                                                Operacional
                                            </option>
                                            <option value="Em Manutenção"
                                                <?php echo e(old('estado', $ativo->estado) == 'Em Manutenção' ? 'selected' : ''); ?>>
                                                Em Manutenção
                                            </option>
                                            <option value="Inativo"
                                                <?php echo e(old('estado', $ativo->estado) == 'Inativo' ? 'selected' : ''); ?>>
                                                Inativo
                                            </option>
                                        </select>

                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Intervalo de Manutenção</label>
                                        <div class="input-group">
                                            
                                            <input type="number" name="intervalo_manutencao"
                                                value="<?php echo e(old('intervalo_manutencao', $ativo->intervalo_manutencao)); ?>"
                                                class="form-control">

                                            

                                            <select class="form-select" name="intervalo_tipo">
                                                <option value="meses"
                                                    <?php echo e(old('intervalo_tipo', $ativo->intervalo_tipo) == 'meses' ? 'selected' : ''); ?>>
                                                    meses
                                                </option>
                                                <option value="anos"
                                                    <?php echo e(old('intervalo_tipo', $ativo->intervalo_tipo) == 'anos' ? 'selected' : ''); ?>>
                                                    anos
                                                </option>
                                            </select>


                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label">Próxima Manutenção</label>
                                        
                                        <input type="date" name="proxima_manutencao"
                                            value="<?php echo e(old('proxima_manutencao', $ativo->proxima_manutencao)); ?>"
                                            class="form-control">

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Manutenção Racionalizável?</label><br>

                                        <input class="form-check-input" type="radio" name="manutencao_racionalizavel"
                                            value="1"
                                            <?php echo e(old('manutencao_racionalizavel', $ativo->manutencao_racionalizavel) == 1 ? 'checked' : ''); ?>>
                                        <label class="form-check-label">Sim</label>
                                        <input class="form-check-input" type="radio" name="manutencao_racionalizavel"
                                            value="0"
                                            <?php echo e(old('manutencao_racionalizavel', $ativo->manutencao_racionalizavel) == 0 ? 'checked' : ''); ?>>
                                        <label class="form-check-label">Não</label>

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Observações</label>
                                        
                                        <textarea class="form-control" name="observacoes" rows="2">
                                        <?php echo e(old('observacoes', $ativo->observacoes)); ?>

                                        </textarea>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="barra_cadastro">

                            <!-- BOTÕES -->
                            <div class="d-flex justify-content-end gap-2">

                                <button type="submit" class="btn btn-primary" id="btnSalvar">
                                    <span class="spinner-border spinner-border-sm d-none" id="loadingSave"></span>
                                    Atualizar
                                </button>

                                <a href=" <?php echo e(route('ativos.index')); ?> " class="btn px-4"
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
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#showModal" onclick="abrirModal('categoria')"><i class="ri-folder-line me-1"></i> Nova Categoria</button>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#showModal" onclick="abrirModal('subcategoria')"><i class="ri-folder-open-line me-1"></i> Nova Subcategoria</button>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#showModal" onclick="abrirModal('marca')"><i class="ri-price-tag-3-line me-1"></i> Nova Marca</button>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal"
                                data-bs-target="#showModal" onclick="abrirModal('modelo')"><i class="ri-puzzle-line me-1"></i> Novo Modelo</button>
                        </div>
                    </div>
                </div>
            </div>


        </div>

    </div>


    
    <div class="modal fade" id="showModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="modalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="formGenerico" class="needs-validation" novalidate>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nome</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3 d-none" id="campoCategoria">
                            <label class="form-label">Categoria</label>
                            <select name="categoria_id" class="form-select">
                                <option value="">Selecione</option>
                                <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($categoria->id); ?>" data-profile-key="<?php echo e(\App\Support\AtivoProfile::profileKeyForCategoria($categoria)); ?>"><?php echo e($categoria->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="mb-3 d-none" id="campoMarca">
                            <label class="form-label">Marca</label>
                            <select name="marca_id" class="form-select">
                                <option value="">Selecione</option>
                                <?php $__currentLoopData = $marcas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $marca): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($marca->id); ?>"><?php echo e($marca->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="">Selecione</option>
                                <option value="Active">Active</option>
                                <option value="Block">Block</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
<!-- listjs init -->
<script src="<?php echo e(URL::asset('build/js/patrimonio/inventario/ativo-specific-fields.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/patrimonio/inventario/edit.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/inventario/edit.blade.php ENDPATH**/ ?>