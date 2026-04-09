<?php $__env->startSection('title', 'Registo de acessos'); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>

        <?php $__env->slot('li_1'); ?> Segurança <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?> Registo de acessos <?php $__env->endSlot(); ?>

    <?php echo $__env->renderComponent(); ?>

    <div class="card">

        <div class="card-body">

            <form method="GET" class="row g-3 mb-3">
                <div class="col-md-4">
                    <label class="form-label">Utilizador</label>

                    <select name="user_id" class="form-select">
                        <option value="">Todos</option>
                        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($user->id); ?>" <?php echo e(request('user_id') == $user->id ? 'selected' : ''); ?>><?php echo e($user->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                </div>

                <div class="col-md-4">
                    <label class="form-label">Ação</label>

                    <select name="action" class="form-select">
                        <option value="">Todas</option>
                        <?php $__currentLoopData = ['page_view','login','logout']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $action): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($action); ?>" <?php echo e(request('action') == $action ? 'selected' : ''); ?>><?php echo e($action); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>

                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filtrar</button>
                    <a href="<?php echo e(route('access-logs.index')); ?>" class="btn btn-light">Limpar</a>
                </div>

            </form>

            <div class="table-responsive">

                <table class="table table-nowrap align-middle">

                    <thead class="table-light">

                        <tr>
                            <th>Data</th>
                            <th>Utilizador</th>
                            <th>Ação</th>
                            <th>IP</th>
                            <th>Dispositivo</th>
                            <th>Plataforma</th>
                            <th>Navegador</th>
                            <th>Rota</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php $__empty_1 = true; $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($log->created_at?->format('d/m/Y H:i:s')); ?></td>
                                <td><?php echo e($log->user->name ?? 'Sistema'); ?></td>
                                <td><?php echo e($log->action); ?></td>
                                <td><?php echo e($log->ip_address); ?></td>
                                <td><?php echo e($log->device ?? '-'); ?></td>
                                <td><?php echo e($log->platform ?? '-'); ?></td>
                                <td><?php echo e($log->browser ?? '-'); ?></td>
                                <td>
                                    <div><?php echo e($log->route_name ?? '-'); ?></div>
                                    <small class="text-muted"><?php echo e($log->path); ?></small>
                                </td>
                            </tr>

                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                            <tr><td colspan="8" class="text-center text-muted">Nenhum registo encontrado.</td></tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            

        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>

<!-- listjs init -->

<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/access-log/index.blade.php ENDPATH**/ ?>