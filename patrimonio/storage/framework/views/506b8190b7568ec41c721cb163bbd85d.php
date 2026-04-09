<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.two-column'); ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title'); ?>
    <?php echo app('translator')->get('translation.list-js'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link href="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />

    <style>
        /* ====== PAGE LOOK (soft like the image) ====== */
        .ativo-page {
            --card-radius: 16px;
        }

        .page-soft-bg {
            background:
                radial-gradient(1200px 400px at 10% 0%, rgba(93, 124, 255, .12), transparent 60%),
                radial-gradient(900px 300px at 100% 0%, rgba(255, 105, 180, .10), transparent 55%),
                radial-gradient(1000px 500px at 40% 100%, rgba(46, 213, 115, .08), transparent 55%);
            border-radius: 18px;
            padding: 14px;
        }

        .ativo-page .card {
            border-radius: var(--card-radius);
            border: 1px solid rgba(0, 0, 0, .06);
            box-shadow: 0 10px 30px rgba(31, 44, 62, .06);
            background: rgba(255, 255, 255, .86);
            backdrop-filter: blur(6px);
        }

        .ativo-title .tag {
            font-weight: 800;
            letter-spacing: .5px;
        }

        .asset-preview {
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid rgba(0, 0, 0, .06);
            background: #fff;
        }

        .asset-preview img {
            width: 100%;
            height: auto;
            display: block;
        }

        .mini-box {
            border-radius: 14px;
            border: 1px solid rgba(0, 0, 0, .06);
            background: rgba(255, 255, 255, .85);
            padding: 12px;
        }

        .mini-doc {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .mini-doc .doc-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            background: rgba(93, 124, 255, .10);
            color: #5d7cff;
            font-size: 20px;
        }

        .mini-doc .doc-count {
            font-weight: 800;
            font-size: 18px;
            line-height: 1;
        }

        .mini-doc .doc-text {
            color: #6c757d;
            font-weight: 600;
            font-size: 13px;
        }

        .kv-line {
            display: flex;
            align-items: baseline;
            gap: 10px;
            padding: 8px 0;
            border-bottom: 1px dashed rgba(0, 0, 0, .08);
        }

        .kv-line:last-child {
            border-bottom: 0;
        }

        .kv-label {
            width: 190px;
            color: #6c757d;
            font-weight: 600;
            flex: 0 0 auto;
        }

        .kv-dot {
            color: #ff5a6b;
            font-weight: 900;
            margin: 0 2px;
        }

        .kv-value {
            font-weight: 600;
            color: #1f2c3e;
        }

        .mov-item {
            background: rgba(93, 124, 255, .06);
            border: 1px solid rgba(93, 124, 255, .10);
        }

        .quick-btn {
            border-radius: 12px;
            border: 1px solid rgba(0, 0, 0, .06);
            background: rgba(255, 255, 255, .9);
            text-align: left;
            padding: 10px 12px;
            font-weight: 700;
            color: #34495e;
            text-decoration: none;
        }

        .quick-btn:hover {
            background: rgba(93, 124, 255, .08);
            color: #1f2c3e;
        }

        .pill-soft {
            background: rgba(0, 0, 0, .04);
            border-radius: 999px;
            padding: 2px 10px;
            font-weight: 700;
            font-size: 12px;
            color: #6c757d;
            white-space: nowrap;
        }

        /* breadcrumb simples */
        .breadcrumb-lite {
            color: #6c757d;
            font-weight: 600;
            font-size: 13px;
        }

        .breadcrumb-lite a {
            color: #5d7cff;
            text-decoration: none;
        }

        .breadcrumb-lite a:hover {
            text-decoration: underline;
        }
    </style>
    
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?>
            Listar
        <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?>
            Visualiza Ativo
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <?php if(session('success')): ?>
        <script>
            document.addEventListener("DOMContentLoaded", function() {

                Swal.fire({
                    icon: "success",
                    title: "Sucesso!",
                    text: "<?php echo e(session('success')); ?>",
                    confirmButtonColor: "#1f2c3e",
                    timer: 2000,
                    showConfirmButton: false
                });

            });
        </script>


        <?php if(session('success')): ?>
            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    Swal.fire({
                        icon: "success",
                        title: "Sucesso!",
                        text: "<?php echo e(session('success')); ?>",
                        confirmButtonColor: "#1f2c3e",
                        timer: 2000,
                        showConfirmButton: false
                    });
                });
            </script>
        <?php endif; ?>
    <?php endif; ?>


    <?php
        $kz = fn($v) => number_format((float) ($v ?? 0), 2, ',', '.') . ' Kz';
        $dt = fn($d) => $d ? \Carbon\Carbon::parse($d)->format('d/m/Y') : '-';
        $anos = fn($v) => $v ? $v . ' anos' : '-';
    ?>


    <div class="row">
        <div class="col-lg-12">
            <div class="page-soft-bg">

                <!-- TOP BAR -->
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                    <div class="ativo-title">
                        <h4 class="mb-0">
                            <span class="text-primary tag"><?php echo e($ativo->etiqueta); ?></span>
                            <span class="text-muted fw-normal ms-2"><?php echo e($ativo->descricao); ?></span>
                        </h4>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('ativos.edit', $ativo)); ?>" class="btn btn-success">
                            <i class="ri-edit-line me-1"></i> Editar
                        </a>

                        

                    </div>
                </div>

                <div class="row g-3">
                    <!-- MAIN -->
                    <div class="col-12 col-xxl-9">

                        <!-- Informações do Ativo -->
                        <div class="card mb-3">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h6 class="mb-0">Informações do Ativo</h6>

                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                        <i class="ri-more-2-fill"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="<?php echo e(route('ativos.edit', $ativo)); ?>">
                                                <i class="ri-edit-line me-2"></i>Editar
                                            </a>
                                        </li>

                                        

                                    </ul>
                                </div>
                            </div>

                            <div class="card-body">
                                <div class="row g-3">
                                    <!-- LEFT: image + docs -->
                                    <div class="col-12 col-md-4">
                                        <div class="asset-preview mb-3">
                                            <img src="<?php echo e($ativo->arquivo_fotografico ? asset('storage/' . $ativo->arquivo_fotografico) : asset('build/images/placeholder.png')); ?>"
                                                alt="Imagem do ativo">
                                        </div>
                                    </div>

                                    <!-- RIGHT: fields -->
                                    <div class="col-12 col-md-8">

                                        <div class="kv-line">
                                            <div class="kv-label">Etiqueta</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->etiqueta); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Marca</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->marca->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Categoria</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->categoria->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Modelo</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->modelo->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Subcategoria</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->subcategoria->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Responsável</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->responsavel->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Área</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->area->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Polo</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->area->polo->name ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Fornecedor</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->fornecedor->nome ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Valor de Aquisição</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($kz($ativo->valor_aquisicao)); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Vida Útil</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($anos($ativo->vida_util_anos)); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Data de Aquisição</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($dt($ativo->data_aquisicao)); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Taxa de Amortização</div><span class="kv-dot">•</span>
                                            <div class="kv-value">
                                                
                                                <?php echo e(number_format((float) ($ativo->taxa_amortizacao ?? 0), 2, ',', '.')); ?>%
                                            </div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Depreciação Acumulada</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($kz($ativo->depreciacao_acumulada)); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Valor Atual</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($kz($ativo->valor_atual ?? $ativo->valor_aquisicao)); ?>

                                            </div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Valor Residual</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($kz($ativo->valor_residual)); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Estado</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->estado ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Intervalo de Manutenção</div><span
                                                class="kv-dot">•</span>
                                            <div class="kv-value">
                                                <?php if($ativo->intervalo_manutencao): ?>
                                                    <?php echo e($ativo->intervalo_manutencao); ?> <?php echo e($ativo->intervalo_tipo ?? ''); ?>

                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Próxima Manutenção</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($dt($ativo->proxima_manutencao)); ?></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php echo $__env->make('pages.inventario.partials.dados-especificos-show', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

                        <!-- Bottom cards -->
                        <div class="row g-3">
                            <!-- Documentação -->
                            <div class="col-12 col-lg-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="mb-0">Documentação</h6>
                                    </div>

                                    <?php
                                        use Illuminate\Support\Facades\Storage;
                                        use Illuminate\Support\Str;

                                        $extIcon = function ($path) {
                                            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                            return match ($ext) {
                                                'pdf' => 'ri-file-pdf-line',
                                                'doc', 'docx' => 'ri-file-word-line',
                                                'xls', 'xlsx' => 'ri-file-excel-line',
                                                'png', 'jpg', 'jpeg', 'webp' => 'ri-image-line',
                                                'zip', 'rar' => 'ri-file-zip-line',
                                                default => 'ri-file-2-line',
                                            };
                                        };

                                        $extLabel = function ($path) {
                                            $ext = strtoupper(pathinfo($path, PATHINFO_EXTENSION));
                                            return $ext ?: 'ARQ';
                                        };

                                        $humanSize = function ($path) {
                                            try {
                                                $bytes = Storage::disk('public')->size($path);
                                            } catch (\Throwable $e) {
                                                return '—';
                                            }
                                            if ($bytes < 1024) {
                                                return $bytes . ' B';
                                            }
                                            $kb = $bytes / 1024;
                                            if ($kb < 1024) {
                                                return number_format($kb, 1, ',', '.') . ' KB';
                                            }
                                            $mb = $kb / 1024;
                                            return number_format($mb, 1, ',', '.') . ' MB';
                                        };
                                    ?>

                                    <div class="card-body">
                                        <?php if(!empty($ativo->documentos_relacionados) && is_array($ativo->documentos_relacionados)): ?>
                                            <div class="doc-list">
                                                <?php $__currentLoopData = $ativo->documentos_relacionados; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $doc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php
                                                        $fileName = basename($doc);
                                                        $prettyName = Str::limit($fileName, 38);
                                                        $url = asset('storage/' . $doc);
                                                    ?>

                                                    <div class="doc-item">
                                                        <div class="doc-ico">
                                                            <i class="<?php echo e($extIcon($doc)); ?>"></i>
                                                        </div>

                                                        <div class="doc-main">
                                                            <a class="doc-name" href="<?php echo e($url); ?>"
                                                                target="_blank" title="<?php echo e($fileName); ?>">
                                                                <?php echo e($prettyName); ?>

                                                            </a>

                                                            <div class="doc-sub">
                                                                <span class="doc-pill"><?php echo e($extLabel($doc)); ?></span>
                                                                <span><?php echo e($humanSize($doc)); ?></span>
                                                            </div>
                                                        </div>

                                                        <div class="doc-actions">
                                                            <a class="btn btn-sm btn-light doc-open"
                                                                href="<?php echo e($url); ?>" target="_blank">
                                                                <i class="ri-external-link-line me-1"></i> Abrir
                                                            </a>
                                                        </div>
                                                    </div>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-muted">Nenhum documento associado.</div>
                                        <?php endif; ?>
                                    </div>


                                </div>
                            </div>

                            <!-- Gestão de Manutenção -->
                            <div class="col-12 col-lg-6">
                                <div class="card">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h6 class="mb-0">Gestão de Manutenção</h6>

                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" type="button"
                                                data-bs-toggle="dropdown">
                                                <i class="ri-more-2-fill"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="#">Ver histórico</a></li>
                                            </ul>
                                        </div>
                                    </div>

                                    <div class="card-body">
                                        <p class="text-muted mb-2"><?php echo e($ativo->observacoes ?? 'Sem observações.'); ?></p>

                                        <div class="kv-line">
                                            <div class="kv-label">Estado</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($ativo->estado ?? '-'); ?></div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Manutenção Racionalizada?</div><span
                                                class="kv-dot">•</span>
                                            <div class="kv-value">
                                                <?php echo e((int) ($ativo->manutencao_racionalizavel ?? 0) === 1 ? 'Sim' : 'Não'); ?>

                                            </div>
                                        </div>

                                        <div class="kv-line">
                                            <div class="kv-label">Próxima Manutenção</div><span class="kv-dot">•</span>
                                            <div class="kv-value"><?php echo e($dt($ativo->proxima_manutencao)); ?></div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SIDEBAR -->
                    <div class="col-12 col-xxl-3">
                        <!-- Movimentações -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h6 class="mb-0">Histórico de Manutenção</h6>
                            </div>

                            <div class="card-body">
                                <?php $__empty_1 = true; $__currentLoopData = $historicosManutencao; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $historico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="mov-item p-2 rounded-3 mb-2">
                                        <div class="d-flex align-items-center justify-content-between">
                                            <span class="badge bg-light text-muted"><?php echo e($historico->data_conclusao ? \Carbon\Carbon::parse($historico->data_conclusao)->format('d/m/Y') : '-'); ?></span>
                                            <span class="badge bg-success-subtle text-success">Concluída</span>
                                        </div>
                                        <div class="mt-1 fw-bold text-primary">
                                            <?php echo e($historico->tipo_manutencao ?? 'Manutenção'); ?>

                                        </div>
                                        <div class="text-muted small">
                                            <?php echo e($historico->descricao ?? 'Sem descrição.'); ?>

                                        </div>
                                        <div class="text-muted small">
                                            Técnico: <?php echo e($historico->tecnico->name ?? '-'); ?>

                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <div class="text-muted">Nenhum histórico concluído para este ativo.</div>
                                <?php endif; ?>

                                <a href="<?php echo e(route('historicos.index')); ?>" class="btn btn-primary w-100 mt-2">
                                    <i class="ri-file-list-3-line me-1"></i> Ver Histórico Completo
                                </a>
                            </div>
                        </div>

                        <!-- Funções Rápidas -->
                        <?php
                            $valorAquisicao = (float) ($ativo->valor_aquisicao ?? 0);
                            $valorAtual = (float) ($ativo->valor_atual ?? $valorAquisicao);
                            $depreciacao = (float) ($ativo->depreciacao_acumulada ?? 0);

                            $percent = $valorAquisicao > 0 ? ($depreciacao / $valorAquisicao) * 100 : 0;
                            $percent = max(0, min(100, $percent));

                            $dataAq = $ativo->data_aquisicao ? \Carbon\Carbon::parse($ativo->data_aquisicao) : null;
                            $mesesUso = $dataAq ? max($dataAq->diffInMonths(now(), false), 0) : 0;
                            $totalMeses = (int) ($ativo->vida_util_anos ?? 0) * 12;
                            $mesesRest = $totalMeses > 0 ? max($totalMeses - $mesesUso, 0) : null;

                            $isFuture = $dataAq ? $dataAq->isFuture() : false;
                        ?>

                        <div class="card amort-card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="ri-funds-line me-2 text-primary"></i>
                                    Amortização do Ativo
                                </h6>
                            </div>

                            <div class="card-body">
                                <div class="amort-hero mb-3">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div>
                                            <p class="amort-title mb-0">Progresso de Depreciação</p>
                                            <div class="amort-sub">
                                                <?php if($isFuture): ?>
                                                    Data de aquisição no futuro — ainda não depreciou
                                                <?php else: ?>
                                                    Baseado na data de aquisição e vida útil
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="amort-percent"><?php echo e(number_format($percent, 2, ',', '.')); ?>%</div>
                                    </div>

                                    <div class="amort-progress mt-2">
                                        <div class="bar" style="width: <?php echo e($percent); ?>%"></div>
                                    </div>
                                </div>

                                <div class="amort-row">
                                    <div class="lbl">Taxa anual</div>
                                    <div class="val">
                                        <?php echo e(number_format((float) ($ativo->taxa_amortizacao ?? 0), 2, ',', '.')); ?>%</div>
                                </div>

                                <div class="amort-row">
                                    <div class="lbl">Valor de aquisição</div>
                                    <div class="val"><?php echo e($kz($valorAquisicao)); ?></div>
                                </div>

                                <div class="amort-row">
                                    <div class="lbl">Depreciação acumulada</div>
                                    <div class="val text-danger"><?php echo e($kz($depreciacao)); ?></div>
                                </div>

                                <div class="amort-row">
                                    <div class="lbl">Valor atual</div>
                                    <div class="val text-success"><?php echo e($kz($valorAtual)); ?></div>
                                </div>

                                <div class="amort-row">
                                    <div class="lbl">Tempo em uso</div>
                                    <div class="val">
                                        <?php echo e($totalMeses ? $mesesUso . ' / ' . $totalMeses . ' meses' : '-'); ?></div>
                                </div>

                                <div class="amort-row">
                                    <div class="lbl">Restante</div>
                                    <div class="val"><?php echo e(is_null($mesesRest) ? '-' : $mesesRest . ' meses'); ?></div>
                                </div>
                            </div>
                        </div>



                    </div>


                </div>

            </div><!-- page-soft-bg -->
        </div>
    </div>



    <?php echo $__env->make('pages.includes.modals.delete', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
<!-- listjs init -->
<script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
<script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/inventario/show.blade.php ENDPATH**/ ?>