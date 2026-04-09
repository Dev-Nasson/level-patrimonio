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
            Marcas/Modelos
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <div class="row">

        <?php echo $__env->make('pages.marcasmodelos.marca', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        
        <?php echo $__env->make('pages.marcasmodelos.modelo', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    </div>


    
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" style="border: none;">

                <div class="modal-header text-white p-3" style="background:#1f2c3e;">

                    <h5 class="modal-title  text-white " id="exampleModalLabel"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal"></button>
                </div>

                <form class="tablelist-form" id="marcaForm" autocomplete="off">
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
                                    <div class="invalid-feedback">Insere a categoria .</div>
                                </div>

                            </div>

                            <div class="col-md-6 mt-2">

                                <div>
                                    <label for="status-field" class="form-label">Categoria</label>
                                    <select name="categoria_id" class="form-select js-example-basic-single" required>
                                        <option value="">Selecione a categoria</option>
                                        <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($categoria->id); ?>"><?php echo e($categoria->name); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </select>

                                </div>

                            </div>

                            <div class="col-md-6 mt-2 ">

                                <div>
                                    <label for="status-field" class="form-label">Status</label>
                                    <select class="form-control" data-trigger name="status-field" id="status-field"
                                        required>
                                        <option value="">Selecione o status</option>
                                        <option value="Active">Active</option>
                                        <option value="Block">Block</option>
                                    </select>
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

    
    <div class="modal fade" id="showModalmodelo" tabindex="-1" aria-labelledby="exampleModalLabelModelo"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" style="border: none;">

                <div class="modal-header p-3" style="background:#1f2c3e;">

                    <h5 class="modal-title text-white " id="exampleModalLabelModelo"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                        id="close-modal-modelo">
                    </button>
                </div>

                
                <form class="tablelist-form" id="ModeloForm" autocomplete="off">

                    <div class="modal-body">

                        <div class="mb-3" id="modal-id" style="display: none;">
                            <label for="id-field-modelo" class="form-label">ID</label>
                            <input type="text" id="id_modelo" class="form-control" placeholder="ID" readonly />
                        </div>

                        <div class="row">

                            <div class="col-md-12">

                                <div>
                                    <label for="customername-field-modelo" class="form-label">Nome</label>
                                    <input type="text" id="customername-field-modelo" class="form-control"
                                        placeholder="" required />
                                    <div class="invalid-feedback">Insere a subcategoria .</div>
                                </div>

                            </div>

                            <div class="col-lg-6 mt-2">
                                <label for="">Marcas</label>
                                <select name="marca_id" class="form-select js-example-basic-single" required>
                                    <option value="">Selecione a marca</option>
                                    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($item->id); ?>"><?php echo e($item->name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>


                            </div>

                            <div class="col-md-6  mt-2">

                                <div>
                                    <label for="status-field-modelo" class="form-label">Status</label>
                                    <select class="form-control" data-trigger name="status-field-modelo"
                                        id="status-field-modelo" required>
                                        <option value="">Status</option>
                                        <option value="Active">Active</option>
                                        <option value="Block">Block</option>
                                    </select>
                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">
                        <div class="hstack gap-2 justify-content-end">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="add-modelo-btn" data-mode="add">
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
<script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
<!-- listjs init -->

<script src="<?php echo e(URL::asset('build/js/patrimonio/modelo/modelo.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/patrimonio/marca/marca.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="<?php echo e(URL::asset('build/js/pages/select2.init.js')); ?>"></script>
<script>
    $(function() {
        const configs = [
            { modal: '#showModal', selector: 'select[name="categoria_id"]' },
            { modal: '#showModalmodelo', selector: 'select[name="marca_id"]' }
        ];

        configs.forEach(function(config) {
            const $modal = $(config.modal);

            function initSelect() {
                const $select = $modal.find(config.selector);
                if ($select.hasClass('select2-hidden-accessible')) {
                    $select.select2('destroy');
                }

                $select.select2({
                    dropdownParent: $modal,
                    width: '100%',
                    placeholder: '-- Selecione --'
                });
            }

            $modal.on('shown.bs.modal', initSelect);
        });
    });
</script>

<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/marcasmodelos/index.blade.php ENDPATH**/ ?>