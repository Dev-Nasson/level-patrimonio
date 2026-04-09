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
            Subcategoria
        <?php $__env->endSlot(); ?>

        <?php $__env->slot('title'); ?>
            Subcategoria
        <?php $__env->endSlot(); ?>

    <?php echo $__env->renderComponent(); ?>

    <div class="row">
        <div class="col-lg-12">

                        <h3>Subcategorias</h3>

            <div class="card">

                

                <div class="card-body">
                    <div class="listjs-table" id="customerList">

                        <div class="row g-4 mb-3">

                            <div class="col-sm-auto">
                                <div>
                                    <button type="button" class="btn btn-primary add-btn" data-bs-toggle="modal"
                                        id="create-btn" data-bs-target="#showModal">
                                        <i class="ri-add-line align-bottom me-1"></i>
                                        Adicionar
                                    </button>
                                </div>

                            </div>

                            <div class="col-sm">
                                <div class="d-flex justify-content-sm-end">

                                    <div class="search-box ms-2">

                                        <input type="text" class="form-control search" placeholder="Pesquisar...">
                                        <i class="ri-search-line search-icon"></i>

                                    </div>

                                    <!-- BOTÃO -->
                                    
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

                                        <td class="customer_name"></td>

                                        <td>
                                            <span class="status"></span>
                                        </td>

                                        <td>
                                            <button class="btn btn-sm btn-danger edit-item-btn" data-bs-toggle="modal"
                                                data-bs-target="#showModal">
                                                <i class="bx bx-edit-alt"></i>
                                                Editar
                                            </button>

                                            <button class="btn btn-sm btn-primary remove-item-btn" data-bs-toggle="modal"
                                                data-bs-target="#deleteRecordModal">
                                                <i class="bx bx-trash"></i>
                                                Remover
                                            </button>
                                        </td>
                                    </tr>

                                </tbody>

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
                                <select name="categoria_id" id="categoria-field" class="js-example-basic-single form-select" required>
                                    <option value="">-- Selecione --</option>
                                    <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($categoria->id); ?>">
                                            <?php echo e($categoria->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <div class="invalid-feedback">Selecione a categoria.</div>
                            </div>

                            <div class="col-md-6  mt-2">

                                <div>
                                    <label for="status-field" class="form-label">Status</label>
                                    <select class="js-example-basic-single form-select" name="status-field" id="status-field"
                                        required>
                                        <option value="">-- Selecione --</option>
                                        <option value="Active">Active</option>
                                        <option value="Block">Block</option>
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

                            
                            
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>



       <?php echo $__env->make('pages.includes.modals.delete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>



<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>

<!-- listjs init -->
<script src="<?php echo e(URL::asset('build/js/patrimonio/subcategoria/subcategoria.js')); ?>"></script>

<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="<?php echo e(URL::asset('build/js/pages/select2.init.js')); ?>"></script>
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

<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/subcategoria/index.blade.php ENDPATH**/ ?>