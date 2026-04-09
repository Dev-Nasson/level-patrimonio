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

    <style>
        #showModal .modal-content {
            border: 0;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, 0.18);
            max-height: 90vh;
            /* importante */
        }

        #showModal .modal-header {
            background: linear-gradient(135deg, #1f2c3e 0%, #2e4765 100%);
            flex-shrink: 0;
        }

        #showModal .btn-close-white {
            filter: brightness(0) invert(1);
            opacity: .9;
        }

        /* NOVO: faz o form ocupar toda a altura do modal */
        #showModal #racionalizacaoForm {
            display: flex;
            flex-direction: column;
            height: 100%;
            min-height: 0;
        }

        /* NOVO: área com scroll */
        #showModal .modal-body {
            overflow-y: auto;
            min-height: 0;
        }

        /* NOVO: footer fixo em baixo */
        #showModal .modal-footer {
            flex-shrink: 0;
            background: #fff;
        }

        .modal-soft-section {
            background: #f8fafc;
            border: 1px solid #eef2f7;
            border-radius: 16px;
            padding: 1rem;
        }

        .raci-summary-bar {
            background: linear-gradient(135deg, rgba(13, 110, 253, .08), rgba(255, 193, 7, .10));
            border: 1px solid rgba(13, 110, 253, .08);
            border-radius: 16px;
            padding: 1rem 1.1rem;
        }

        .raci-summary-id {
            font-size: .8rem;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .raci-summary-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1f2c3e;
        }

        .raci-card {
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            padding: 1rem;
            height: 100%;
            transition: all .2s ease;
        }

        .raci-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .raci-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: .35rem;
        }

        .raci-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2c3e;
            line-height: 1.4;
            word-break: break-word;
        }

        .raci-flow-box {
            background: #f8fafc;
            border: 1px dashed #cfd8e3;
            border-radius: 14px;
            padding: 1rem;
        }

        .raci-flow-step {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .raci-flow-item {
            flex: 1;
            min-width: 180px;
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 12px;
            padding: .9rem 1rem;
        }

        .raci-flow-arrow {
            font-size: 1.4rem;
            font-weight: 700;
            color: #0d6efd;
        }

        .raci-highlight-box {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e7edf5;
            border-radius: 16px;
            padding: 1rem;
        }

        #racionalizacaoTable td.ativo {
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

        /* opcional: scrollbar mais bonita */
        #showModal .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        #showModal .modal-body::-webkit-scrollbar-thumb {
            background: rgba(31, 44, 62, 0.22);
            border-radius: 10px;
        }

        #showModal .modal-body::-webkit-scrollbar-track {
            background: transparent;
        }
    </style>



<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?>
            Listar
        <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?>
            Racionalização
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <div class="row">
        <div class="col-lg-12">

            <h3 style="margin-top:20px; float:left;">Racionalização</h3>

            <div class="row align-items-center mb-3">
                <div class="col d-flex justify-content-end">
                    <div class="raci-cards d-flex gap-3 flex-wrap justify-content-end">

                        <div class="raci-card raci-orange">

                            <div class="raci-top">
                                <span class="raci-icon"><i class="ri-alert-line"></i></span>
                                <span class="raci-title"> Pendentes </span>
                            </div>
                            <div class="raci-value" id="totalpendentes">0</div>
                        </div>

                        <div class="raci-card raci-teal">
                            <div class="raci-top">
                                <span class="raci-icon"><i class="ri-checkbox-circle-line"></i></span>
                                <span class="raci-title"> Aprovados </span>
                            </div>
                            <div class="raci-value" id="totalaprovados">0</div>
                        </div>

                        <div class="raci-card raci-red">
                            <div class="raci-top">
                                <span class="raci-icon"><i class="ri-close-circle-line"></i></span>
                                <span class="raci-title"> Rejeitadas </span>
                            </div>
                            <div class="raci-value" id="totalrejeitados">0</div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">

                    <div class="listjs-table" id="racionalizacaoList">

                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                    id="create-btn" data-bs-target="#showModal">
                                    <i class="ri-add-line align-bottom me-1"></i> Adicionar
                                </button>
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
                            <table class="table align-middle table-nowrap" id="racionalizacaoTable">
                                <thead class="table-light">

                                    <tr>
                                        <th class="sort" data-sort="id">Nº Ordem</th>
                                        <th class="sort" data-sort="codigo">Código</th>
                                        <th class="sort" data-sort="ativo">Ativo</th>
                                        <th class="sort" data-sort="area">Área</th>
                                        <th class="sort" data-sort="origem">Origem</th>
                                        <th class="sort" data-sort="proposta">Proposta</th>
                                        <th class="sort" data-sort="estado">Estado</th>
                                        <th>Ações</th>
                                    </tr>

                                </thead>

                                <tbody class="list form-check-all">

                                    <tr class="list-item">
                                        <td class="id fw-semibold"></td>
                                        <td class="ativo_id d-none"></td>
                                        <td class="area_id d-none"></td>
                                        <td class="codigo"></td>
                                        <td class="ativo"></td>
                                        <td class="area"></td>
                                        <td class="origem"></td>
                                        <td class="proposta"></td>
                                        <td><span class="estado"></span></td>

                                        <td class="action">

                                            <div class="d-flex flex-wrap gap-2">

                                                <button class="btn btn-sm btn-primary edit-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal">
                                                    <i class="bx bx-edit-alt"></i> Editar
                                                </button>

                                                <button class="btn btn-sm btn-danger remove-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#deleteRecordModal">
                                                    <i class="bx bx-trash"></i> Remover
                                                </button>


                                                <button class="btn btn-sm btn-success view-item-btn" data-bs-toggle="modal"
                                                    data-bs-target="#showModal" title="Visualizar">
                                                    <i class="bx bx-show"></i>
                                                </button>

                                            </div>

                                        </td>

                                    </tr>

                                </tbody>
                            </table>

                            <?php echo $__env->make('pages.includes.notfound', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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


    
    
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content racionalizacao-modal-content">
                <div class="modal-header p-4">
                    <div>
                        <h5 class="modal-title text-white mb-1" id="exampleModalLabel">Adicionar racionalização</h5>
                        <p class="mb-0 text-white-50 small" id="modal-subtitle">
                            Preencha os dados para registrar a racionalização do ativo
                        </p>
                    </div>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form needs-validation d-flex flex-column h-100" id="racionalizacaoForm"
                    autocomplete="off" novalidate>
                    <div class="modal-body p-4 racionalizacao-modal-body">

                        <input type="text" id="id-field" class="form-control d-none" readonly />

                        
                        <div id="racionalizacao-view-panel" class="d-none">
                            <div class="raci-summary-bar mb-4">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <div>
                                        <div class="raci-summary-id" id="view-codigo-resumo">RACI-0001</div>
                                        <div class="raci-summary-title" id="view-ativo-resumo">Ativo não informado</div>
                                    </div>

                                    <div id="view-estado-badge"></div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-4">
                                    <div class="raci-card">
                                        <div class="raci-label">ID do registo</div>
                                        <div class="raci-value" id="view-id">-</div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="raci-card">
                                        <div class="raci-label">Código</div>
                                        <div class="raci-value" id="view-codigo">-</div>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="raci-card">
                                        <div class="raci-label">Estado</div>
                                        <div class="raci-value" id="view-estado-texto">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <div class="raci-card">
                                        <div class="raci-label">Ativo</div>
                                        <div class="raci-value" id="view-ativo">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="raci-card">
                                        <div class="raci-label">Área</div>
                                        <div class="raci-value" id="view-area">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="raci-flow-box mb-3">
                                <div class="raci-label mb-3">Fluxo da racionalização</div>

                                <div class="raci-flow-step">
                                    <div class="raci-flow-item">
                                        <div class="raci-label">Origem</div>
                                        <div class="raci-value" id="view-origem">-</div>
                                    </div>

                                    <div class="raci-flow-arrow">→</div>

                                    <div class="raci-flow-item">
                                        <div class="raci-label">Proposta</div>
                                        <div class="raci-value" id="view-proposta">-</div>
                                    </div>
                                </div>
                            </div>

                            <div class="raci-highlight-box mb-3">
                                <div class="raci-label">Motivo da racionalização</div>
                                <div class="raci-value" id="view-motivo">-</div>
                            </div>

                            <div class="view-divider"></div>

                            <div class="raci-highlight-box">
                                <div class="raci-label">Resumo estratégico</div>
                                <div class="raci-value" id="view-resumo-estrategico">
                                    Sem resumo disponível.
                                </div>
                            </div>
                        </div>

                        
                        <div id="racionalizacao-form-panel">
                            <div class="modal-soft-section">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Ativo *</label>
                                        <select id="ativo-field" class="js-example-basic-single form-select" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione o ativo.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Área *</label>
                                        <select id="area-field" class="js-example-basic-single form-select" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione a área.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Código *</label>
                                        <input id="codigo-field" type="text" class="form-control" required />
                                        <div class="invalid-feedback">Informe o código.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Origem *</label>
                                        <select class="form-select" id="origem-field" required>
                                            <option value="">-- Selecione --</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione a origem.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Proposta *</label>
                                        <select class="form-select" id="proposta-field" required>
                                            <option value="">-- Selecione --</option>
                                            <option value="Transferir">Transferir</option>
                                            <option value="Substituir">Substituir</option>
                                            <option value="Desativar">Desativar</option>
                                            <option value="Redistribuir">Redistribuir</option>
                                            <option value="Avaliar a troca">Avaliar a troca</option>
                                        </select>
                                        <div class="invalid-feedback">Selecione a proposta.</div>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Estado *</label>
                                        <select id="estado-field" class="form-select" required>
                                            <option value="Pendente">Pendente</option>
                                            <option value="Aprovada">Aprovada</option>
                                            <option value="Rejeitada">Rejeitada</option>
                                        </select>
                                    </div>

                                    <div class="col-12 d-none" id="motivo-field-wrapper">
                                        <label class="form-label" id="motivo-label">Motivo da racionalização *</label>
                                        <textarea id="motivo-field" class="form-control" rows="3" maxlength="2000"
                                            placeholder="Descreva o motivo da racionalização"></textarea>
                                        <div class="invalid-feedback">Informe o motivo da racionalização.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer px-4 pb-4 pt-0 border-0">
                        <div class="hstack gap-2 justify-content-end w-100">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>

                            <button type="button" class="btn btn-outline-primary d-none" id="edit-from-view-btn">
                                Editar racionalização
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

    <?php echo $__env->make('pages.includes.modals.delete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="<?php echo e(URL::asset('build/js/pages/select2.init.js')); ?>"></script>

    
    <script src="<?php echo e(URL::asset('build/js/patrimonio/racionalizacao/racionalizacao.js')); ?>"></script>

    <script>
        $(function() {
            const $modal = $('#showModal');
            $modal.on('shown.bs.modal', function() {
                const $selects = $(this).find('.js-example-basic-single');
                $selects.each(function() {
                    const $s = $(this);
                    if ($s.hasClass('select2-hidden-accessible')) $s.select2('destroy');
                    $s.select2({
                        dropdownParent: $modal,
                        width: '100%'
                    });
                });
            });
        });
    </script>

    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/racionalizacao/index.blade.php ENDPATH**/ ?>