<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title><?php echo e($titulo); ?></title>

    <style>

        @page {
            margin: 22px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #0f172a;
            font-size: 11px;
        }

        .header {
            border-bottom: 2px solid #1e3a5f;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .subtitle {
            font-size: 11px;
            color: #475569;
        }

        .meta {
            margin-top: 8px;
            font-size: 10px;
            color: #64748b;
        }

        .summary {
            width: 100%;
            margin: 14px 0 12px;
        }

        .summary td {
            width: 33.33%;
            padding: 8px;
        }

        .summary-box {
            border: 1px solid #dbe4ef;
            border-radius: 10px;
            padding: 10px;
        }

        .summary-label {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 700;
        }

        .chips {
            margin: 8px 0 14px;
        }

        .chip {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 999px;
            padding: 4px 8px;
            margin: 0 6px 6px 0;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 10px;
            text-transform: uppercase;
            padding: 8px;
            border: 1px solid #dbe4ef;
            text-align: left;
        }

        tbody td {
            padding: 7px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: top;
        }

        td.assets-cell {
            line-height: 1.35;
        }

        td.assets-cell .asset-item {
            display: block;
            margin-bottom: 8px;
        }

        td.assets-cell .asset-item:last-child {
            margin-bottom: 0;
        }

        tbody tr:nth-child(even) {
            background: #fcfdff;
        }

        .footer {
            margin-top: 12px;
            font-size: 9px;
            color: #64748b;
            text-align: right;
        }
    </style>

</head>

<body>

    <div class="header">

        
        <img src="" alt="Logo da empresa ">
        <div class="title"><?php echo e($titulo); ?></div>
        <div class="subtitle"><?php echo e($subtitulo); ?></div>
        <div class="meta">Gerado em <?php echo e($generated_at->format('d/m/Y H:i')); ?> • <?php echo e($count); ?> registo(s)</div>

    </div>

    <table class="summary" cellspacing="0" cellpadding="0">

        <tr>
            <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <td>
                    <div class="summary-box">
                        <div class="summary-label"><?php echo e($item['label']); ?></div>
                        <div class="summary-value"><?php echo e($item['value']); ?></div>
                    </div>
                </td>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tr>

    </table>

    <?php if(!empty($active_filters)): ?>
        <div class="chips">
            <?php $__currentLoopData = $active_filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <span class="chip"><?php echo e($filter['label']); ?>: <?php echo e($filter['value']); ?></span>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <?php $__currentLoopData = $columns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $column): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <th><?php echo e($column); ?></th>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <?php $__currentLoopData = $row; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cell): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $isCompraAssetsCell = $tipo === 'compras' && $loop->index === 3;
                        ?>
                        <td class="<?php echo e($isCompraAssetsCell ? 'assets-cell' : ''); ?>">
                            <?php if($isCompraAssetsCell): ?>
                                <?php
                                    $assetLines = preg_split('/\r\n|\r|\n/', (string) $cell) ?: [];
                                    $assetLines = array_values(array_filter(array_map('trim', $assetLines), fn ($line) => $line !== ''));
                                ?>
                                <?php if(empty($assetLines)): ?>
                                    —
                                <?php else: ?>
                                    <?php $__currentLoopData = $assetLines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assetLine): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <span class="asset-item"><?php echo e($assetLine); ?></span>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php echo e($cell); ?>

                            <?php endif; ?>
                        </td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="<?php echo e(count($columns)); ?>">Nenhum registo encontrado.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="footer">Relatório emitido pela Level-Soft.</div>
</body>

</html>
<?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/relatorios/pdf.blade.php ENDPATH**/ ?>