<?php
    $linhasDadosEspecificos = \App\Support\AtivoProfile::displayRows($ativo->categoria, $ativo->dados_especificos ?? []);
?>

<?php if(count($linhasDadosEspecificos)): ?>
    <div class="card mb-3">
        <div class="card-header">
            <h6 class="mb-0">Dados específicos do ativo</h6>
        </div>

        <div class="card-body">
            <?php $__currentLoopData = $linhasDadosEspecificos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $linha): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="kv-line">
                    <div class="kv-label"><?php echo e($linha['label']); ?></div><span class="kv-dot">•</span>
                    <div class="kv-value"><?php echo e($linha['value']); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/inventario/partials/dados-especificos-show.blade.php ENDPATH**/ ?>