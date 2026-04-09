
<?php $__env->startSection('title'); ?>
    Áreas
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link href="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?> Listar <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?> Área <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="areaList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-auto">
                                <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal" id="create-btn" data-bs-target="#showModal">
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
                            <table class="table align-middle table-nowrap" id="areaTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:90px;">Nº Ordem</th>
                                        <th class="d-none sort" data-sort="id">ID</th>
                                        <th class="sort" data-sort="area_nome">Nome</th>
                                        <th class="sort" data-sort="polo_nome">Polo</th>
                                        <th class="sort" data-sort="status">Status</th>
                                        <th class="sort" data-sort="action">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="list area-list">
                                    <tr>
                                        <td class="ordem-col"></td>
                                        <td class="id d-none"></td>
                                        <td class="area_nome"></td>
                                        <td class="polo_nome"></td>
                                        <td class="status"></td>
                                        <td class="action"></td>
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

    <div class="modal fade" id="showModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header text-white p-3" style="background:#1f2c3e;">
                    <h5 class="modal-title text-white" id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" id="close-modal"></button>
                </div>
                <form class="tablelist-form needs-validation" id="areaForm" autocomplete="off" novalidate>
                    <div class="modal-body">
                        <input type="text" id="id-field" class="form-control d-none" readonly />
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name-field" class="form-label">Nome da Área</label>
                                <input type="text" id="name-field" class="form-control" placeholder="Nome da Área" required />
                                <div class="invalid-feedback">Insira o nome da área.</div>
                            </div>
                            <div class="col-md-6">
                                <label for="polo-field" class="form-label">Polo</label>
                                <select class="form-select" id="polo-field" required>
                                    <option value="">Selecione o polo</option>
                                </select>
                                <div class="invalid-feedback">Selecione o polo.</div>
                            </div>
                            <div class="col-md-12">
                                <label for="status-field" class="form-label">Status</label>
                                <select class="form-select" id="status-field" required>
                                    <option value="">Selecione o status</option>
                                    <option value="Active">Active</option>
                                    <option value="Block">Block</option>
                                </select>
                                <div class="invalid-feedback">Selecione o status.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                        <button type="button" class="btn btn-primary" id="add-btn" data-mode="add">Adicionar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php echo $__env->make('pages.includes.modals.delete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/patrimonio/area/area.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/area/index.blade.php ENDPATH**/ ?>