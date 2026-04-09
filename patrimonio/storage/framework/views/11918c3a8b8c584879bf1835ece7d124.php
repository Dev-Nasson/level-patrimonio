<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.two-column'); ?>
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
            Compras
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <style>
        .itens-table {
            width: 100%;
            table-layout: fixed;
        }

        .itens-table td,
        .itens-table th {
            vertical-align: top;
            min-width: 0;
        }

        .itens-table .form-control,
        .itens-table .form-select {
            min-height: 38px;
        }

        .itens-table .item-remove {
            min-height: 38px;
            min-width: 38px;
        }

        .itens-table .item-ativo,
        .itens-table .select2-container {
            width: 100% !important;
            max-width: 100%;
        }

        .itens-table .select2-selection--single {
            min-height: 38px;
            display: flex;
            align-items: center;
        }

        .itens-table .select2-selection__rendered {
            max-width: 100%;
            overflow: hidden !important;
            text-overflow: ellipsis;
            white-space: nowrap;
            padding-right: 24px !important;
        }

        .itens-table .select2-selection__arrow {
            height: 100% !important;
        }

        /* ✅ Visual do modo Visualizar */
        .purchase-summary {
            border: 1px solid #e9edf5;
            border-radius: 16px;
            padding: 16px;
            background:
                radial-gradient(800px 240px at 10% 0%, rgba(93, 124, 255, .15), transparent 55%),
                radial-gradient(800px 240px at 100% 0%, rgba(16, 185, 129, .12), transparent 55%),
                #fff;
        }

        .purchase-obs {
            background: #f8fafc;
            border: 1px dashed #e9edf5;
            border-radius: 12px;
            padding: 10px 12px;
            min-height: 44px;
        }

        .purchase-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            border: 1px solid #e9edf5;
            border-radius: 16px;
            padding: 12px 14px;
            background: #fff;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
        }

        .purchase-item+.purchase-item {
            margin-top: 10px;
        }

        .purchase-item img {
            width: 64px;
            height: 64px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e9edf5;
            background: #f1f5f9;
        }

        .purchase-item-title {
            font-weight: 800;
            line-height: 1.2;
        }

        .purchase-item-sub {
            color: #64748b;
            font-size: .85rem;
            margin-top: 2px;
        }

        .purchase-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 8px;
        }

        .purchase-pill {
            background: #f1f5ff;
            border: 1px solid #dbe7ff;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: .85rem;
        }

        .purchase-pill strong {
            font-weight: 900;
        }
    </style>

    <div class="row">

        <div class="col-lg-12">

            <h3>Compras</h3>

            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="compraList">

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
                            <table class="table align-middle table-nowrap" id="compraTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="sort" data-sort="id"> Nº Ordem</th>
                                        <th class="sort" data-sort="fornecedor_nome">Fornecedor</th>
                                        <th class="sort" data-sort="data_compra_display">Data</th>
                                        <th class="sort" data-sort="total_compra_display">Total</th>
                                        <th class="sort" data-sort="itens_count">Nº de Itens</th>
                                        <th class="sort" data-sort="ativos_lista">Ativos</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th class="sort" data-sort="action">Ações</th>
                                    </tr>
                                </thead>

                                <tbody class="list compra-list form-check-all"></tbody>
                            </table>

                            <?php echo $__env->make('pages.includes.notfound', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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

    
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form id="compraForm" autocomplete="off">
                    <div class="modal-body">

                        <input type="hidden" id="id-field">

                        <!-- ✅ RESUMO BONITO (somente VIEW) -->
                        <div id="view-summary" class="d-none mb-3">
                            <div class="purchase-summary">
                                <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                                    <div>
                                        <div class="text-muted small">Fornecedor</div>
                                        <div class="h6 mb-0" id="view-fornecedor">-</div>
                                    </div>

                                    <div>
                                        <div class="text-muted small">Data</div>
                                        <div class="fw-semibold" id="view-data">-</div>
                                    </div>

                                    <div>
                                        <div class="text-muted small">Status</div>
                                        <div id="view-status">-</div>
                                    </div>

                                    <div class="ms-auto text-end">
                                        <div class="text-muted small">Total</div>
                                        <div class="fs-4 fw-bold" id="view-total">Kz 0,00</div>
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <div class="text-muted small">Observações</div>
                                    <div class="purchase-obs" id="view-obs">—</div>
                                </div>
                            </div>
                        </div>

                        <!-- ✅ FORM (somente ADD/EDIT) -->
                        <div id="form-fields">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="fornecedor-field" class="form-label">Fornecedor</label>
                                    <select id="fornecedor-field" class="form-select" required>
                                        <option value="">Selecione o fornecedor</option>
                                    </select>
                                    <div class="invalid-feedback">Selecione o fornecedor.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="data_compra-field" class="form-label">Data da Compra</label>
                                    <input type="date" id="data_compra-field" class="form-control" required />
                                    <div class="invalid-feedback">Selecione a data.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="status-field" class="form-label">Status</label>
                                    <select id="status-field" class="form-select" required>
                                        <option value="">Selecione o status</option>
                                        <option value="Pendente">Pendente</option>
                                        <option value="Em Processo">Em Processo</option>
                                        <option value="Entregue">Entregue</option>
                                        <option value="Cancelada">Cancelada</option>
                                    </select>
                                    <div class="invalid-feedback">Selecione o status.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="obs-field" class="form-label">Observações</label>
                                    <textarea id="obs-field" class="form-control" rows="2" placeholder="Opcional"></textarea>
                                </div>
                            </div>
                        </div>

                        
                        <div class="card border mt-3">
                            <div class="card-header d-flex align-items-center gap-2">
                                <i class="ri-list-check-2"></i>
                                <strong>Itens da Compra</strong>
                            </div>

                            <div class="card-body">

                                <!-- ✅ ITENS (VIEW) -->
                                <div id="view-items" class="d-none"></div>

                                <!-- ✅ ITENS (ADD/EDIT) -->
                                <div id="edit-items-area">
                                    <div class="table-responsive">
                                        <table class="table table-sm align-top itens-table">
                                            <thead class="table-light">

                                                <tr>
                                                    <th style="width:38%">Produto/Ativo</th>
                                                    <th style="width:12%">Quantidade</th>
                                                    <th style="width:18%">Preço Unitário</th>
                                                    <th style="width:18%">Total</th>
                                                    <th style="width:14%">Ações</th>
                                                </tr>

                                            </thead>
                                            <tbody id="itens-body"></tbody>
                                        </table>
                                    </div>

                                    <button type="button" class="btn btn-soft-primary" id="add-item-btn">
                                        <i class="ri-add-line me-1"></i> Adicionar Item
                                    </button>

                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    <div class="px-3 py-2 rounded border">
                                        <span class="me-2">Total da Compra:</span>
                                        <strong id="total-compra-label">Kz 0,00</strong>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>

                            <!--Some no VIEW -->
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"
        integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>


    <script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>


    <!--select2 cdn-->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="<?php echo e(URL::asset('build/js/pages/select2.init.js')); ?>"></script>

    <script src="<?php echo e(URL::asset('build/js/patrimonio/compra/compra.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/compra/index.blade.php ENDPATH**/ ?>