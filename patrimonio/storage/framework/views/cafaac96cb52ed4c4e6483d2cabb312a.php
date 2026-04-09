<?php $__env->startSection('title'); ?>
    Dashboard
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link href="<?php echo e(URL::asset('build/css/estilo_dashboard.css')); ?>" rel="stylesheet" type="text/css" />
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php

        $dashboardColors = ['#2563eb', '#60a5fa', '#38bdf8', '#94a3b8', '#0ea5e9', '#cbd5e1'];
        $ativosCategoriaSeries = collect($ativosCategoriaSeries ?? []);
        $ativosCategoriaLabels = collect($ativosCategoriaLabels ?? []);
        $custosLabels = collect($custosLabels ?? []);
        $custosSeries = collect($custosSeries ?? []);
        $rentCategorias = collect($rentCategorias ?? []);
        $rentReceita = collect($rentReceita ?? []);
        $rentCusto = collect($rentCusto ?? []);
        $variacaoCustos = round($variacaoCustosPercentual ?? 0, 1);
        $roiRent = round($roiRentabilizacao ?? 0, 1);
        $alertaPercentual = $totalAtivos > 0 ? min(round(($alertasCriticos / $totalAtivos) * 100), 100) : 0;
        $manutencaoExecucao =
            $manutencoesPendentes > 0
                ? max(100 - min(round(($manutencoesUrgentes / max($manutencoesPendentes, 1)) * 100), 100), 10)
                : 100;
        $valorizacaoProgress = min(max(abs(round($percentualValorizado)), 8), 100);
        $mesAtualTexto = now()->translatedFormat('F Y');

    ?>

    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?>
            Dashboard
        <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?>
            Gestão de Património
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <div class="dashboard-shell">
        <div class="executive-hero">
            <div class="row g-4 align-items-center">
                <div class="col-lg-8">
                    <span class="hero-kicker">
                        <i class="ri-shield-star-line"></i> Painel Executivo
                    </span>
                    <h2>Centro de Controlo Patrimonial</h2>
                    <p>
                        Monitorize o desempenho dos ativos, acompanhe a saúde operacional, visualize alertas críticos
                        e tome decisões com mais rapidez através de um dashboard moderno e corporativo.
                    </p>
                </div>

                <div class="col-lg-4">
                    <div class="hero-actions">
                        <a href="javascript:void(0)" class="hero-btn">
                            <i class="ri-calendar-line"></i>
                            <?php echo e(ucfirst($mesAtualTexto)); ?>

                        </a>
                        <a href="<?php echo e(route('ativos.index')); ?>" class="hero-btn">
                            <i class="ri-eye-line"></i>
                            Ver Ativos
                        </a>
                        <a href="<?php echo e(route('ativos.create')); ?>" class="hero-btn hero-btn-primary">
                            <i class="ri-add-line"></i>
                            Novo Ativo
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-xl-3 col-md-6">
                <div class="metric-card metric-blue h-100">
                    <div class="metric-inner">
                        <div class="metric-top">
                            <div>
                                <span class="metric-label">Total de Ativos</span>
                                <h3 class="metric-value"><?php echo e(number_format($totalAtivos, 0, ',', '.')); ?></h3>
                                <div class="metric-meta">
                                    <span class="metric-trend up"><i class="ri-arrow-up-line"></i>
                                        <?php echo e(number_format($novosEsteMes, 0, ',', '.')); ?></span>
                                    <span>novos este mês</span>
                                </div>
                            </div>
                            <div class="metric-icon icon-blue">
                                <i class="ri-archive-drawer-line"></i>
                            </div>
                        </div>

                        <div class="metric-footer">
                            <span><?php echo e(number_format($registosAno, 0, ',', '.')); ?> registos no ano</span>
                            <div class="metric-progress">
                                <div class="metric-progress-bar blue" style="width: <?php echo e($progressoMeta); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="metric-card metric-green h-100">
                    <div class="metric-inner">
                        <div class="metric-top">
                            <div>
                                <span class="metric-label">Valor Patrimonial</span>
                                <h3 class="metric-value"><?php echo e(number_format($valorPatrimonial, 2, ',', '.')); ?>

                                    
                                </h3>
                                <div class="metric-meta">
                                    <span class="metric-trend <?php echo e($percentualValorizado >= 0 ? 'up' : 'down'); ?>">
                                        <i class="ri-funds-line"></i>
                                        <?php echo e($percentualValorizado >= 0 ? '+' : ''); ?><?php echo e(number_format($percentualValorizado, 1, ',', '.')); ?>%
                                    </span>
                                    <span>vs. aquisição</span>
                                </div>
                            </div>
                            <div class="metric-icon icon-green">
                                <i class="ri-money-dollar-circle-line"></i>
                            </div>
                        </div>

                        <div class="metric-footer">
                            <span>Valorização consolidada</span>
                            <div class="metric-progress">
                                <div class="metric-progress-bar green" style="width: <?php echo e($valorizacaoProgress); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="metric-card metric-yellow h-100">
                    <div class="metric-inner">
                        <div class="metric-top">
                            <div>
                                <span class="metric-label">Manutenções Pendentes</span>
                                <h3 class="metric-value"><?php echo e(number_format($manutencoesPendentes, 0, ',', '.')); ?></h3>
                                <div class="metric-meta">
                                    <span class="metric-trend <?php echo e($manutencoesUrgentes > 0 ? 'down' : 'up'); ?>"><i
                                            class="ri-alarm-warning-line"></i>
                                        <?php echo e(number_format($manutencoesUrgentes, 0, ',', '.')); ?></span>
                                    <span>urgentes</span>
                                </div>
                            </div>
                            <div class="metric-icon icon-yellow">
                                <i class="ri-tools-line"></i>
                            </div>
                        </div>

                        <div class="metric-footer">
                            <span>Execução da fila operacional</span>
                            <div class="metric-progress">
                                <div class="metric-progress-bar yellow" style="width: <?php echo e($manutencaoExecucao); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="metric-card metric-red h-100">
                    <div class="metric-inner">
                        <div class="metric-top">
                            <div>
                                <span class="metric-label">Alertas Críticos</span>
                                <h3 class="metric-value"><?php echo e(number_format($alertasCriticos, 0, ',', '.')); ?></h3>
                                <div class="metric-meta">
                                    <span class="metric-trend down"><i class="ri-error-warning-line"></i>
                                        <?php echo e($alertaPercentual); ?>%</span>
                                    <span>da base monitorizada</span>
                                </div>
                            </div>
                            <div class="metric-icon icon-red">
                                <i class="ri-error-warning-line"></i>
                            </div>
                        </div>

                        <div class="metric-footer">
                            <span>Nível de criticidade</span>
                            <div class="metric-progress">
                                <div class="metric-progress-bar red" style="width: <?php echo e(max($alertaPercentual, 8)); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-6">
                <div class="card dashboard-panel-card chart-dark-card h-100 mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-pie-chart-2-line"></i> Distribuição</div>
                            <h5 class="card-title">Ativos por Categoria</h5>
                            <p class="panel-subtitle">Composição atual do património por área de investimento.</p>
                        </div>
                        <a href="javascript:void(0)" class="panel-action-icon">
                            <i class="ri-more-2-fill"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="row align-items-center g-4">
                            <div class="col-lg-6">
                                <div id="ativos-categoria-chart" style="min-height: 265px;"></div>
                            </div>

                            <div class="col-lg-6">
                                <ul class="legend-list">
                                    <?php $__empty_1 = true; $__currentLoopData = $categoriasDistribuicao; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <li>
                                            <div class="legend-item-left">
                                                <span class="legend-dot"
                                                    style="background:<?php echo e($dashboardColors[$index % count($dashboardColors)]); ?>;"></span>
                                                <span><?php echo e($categoria['name']); ?></span>
                                            </div>
                                            <span class="legend-value"><?php echo e($categoria['percentual']); ?>%</span>
                                        </li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <li>
                                            <div class="legend-item-left">
                                                <span class="legend-dot" style="background:#cbd5e1;"></span>
                                                <span>Sem dados</span>
                                            </div>
                                            <span class="legend-value">0%</span>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-12">
                <div class="card dashboard-panel-card h-100 mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-alarm-warning-line"></i> Prioridade</div>
                            <h5 class="card-title">Alertas Críticos</h5>
                            <p class="panel-subtitle">Situações que exigem acompanhamento imediato.</p>
                        </div>
                        <a href="<?php echo e(route('programas.index')); ?>" class="card-actions-link">Ver todos</a>
                    </div>

                    <div class="card-body">
                        <div class="alert-list">
                            <?php $__empty_1 = true; $__currentLoopData = $alertasLista; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $alerta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="alert-item">
                                    <span class="alert-icon"><i class="ri-error-warning-line"></i></span>
                                    <div>
                                        <h6 class="alert-title"><?php echo e($alerta->tipo_manutencao ?? 'Manutenção'); ?> —
                                            <?php echo e(optional($alerta->ativo)->descricao ?? 'Ativo sem descrição'); ?></h6>
                                        <p class="alert-text">
                                            <?php echo e($alerta->descricao ?: 'Intervenção pendente com necessidade de acompanhamento operacional.'); ?>

                                        </p>
                                        <span class="alert-tag"><?php echo e($alerta->prioridade ?? $alerta->status); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="alert-item">
                                    <span class="alert-icon"><i class="ri-checkbox-circle-line"></i></span>
                                    <div>
                                        <h6 class="alert-title">Sem alertas críticos no momento</h6>
                                        <p class="alert-text">Não existem programas pendentes com criticidade elevada.</p>
                                        <span class="alert-tag">Monitorizado</span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-6">
                <div class="card dashboard-panel-card chart-dark-card h-100 mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-line-chart-line"></i> Tendência</div>
                            <h5 class="card-title">Custos de Manutenção</h5>
                            <p class="panel-subtitle">Evolução dos custos operacionais no período analisado.</p>
                        </div>
                        <a href="javascript:void(0)" class="panel-action-icon">
                            <i class="ri-more-2-fill"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        <div id="custos-manutencao-chart" style="min-height: 300px;"></div>
                        <div class="chart-note">
                            O custo mensal <?php echo e($variacaoCustos >= 0 ? 'cresceu' : 'reduziu'); ?>

                            <strong><?php echo e($variacaoCustos >= 0 ? '+' : ''); ?><?php echo e(number_format($variacaoCustos, 1, ',', '.')); ?>%</strong>
                            em comparação ao período anterior.
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xxl-4 col-xl-7">
                <div class="card dashboard-panel-card h-100 mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-folder-history-line"></i> Registos</div>
                            <h5 class="card-title">Últimos Ativos Registados</h5>
                            <p class="panel-subtitle">Patrimónios adicionados recentemente ao sistema.</p>
                        </div>
                        <a href="<?php echo e(route('ativos.index')); ?>" class="panel-action-icon">
                            <i class="ri-more-2-fill"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">

                            <table class="table table-nowrap align-middle dashboard-table">
                                <thead>
                                    <tr>
                                        <th>Etiqueta</th>
                                        <th>Categoria</th>
                                        <th>Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__empty_1 = true; $__currentLoopData = $ultimosAtivos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ativo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                        <tr>
                                            <td>
                                                <span class="asset-name">
                                                    <?php echo e($ativo->etiqueta
                                                        ? (strlen($ativo->etiqueta) > 45
                                                            ? substr($ativo->etiqueta, 0, 45) . '...'
                                                            : $ativo->etiqueta)
                                                        : 'Sem descrição'); ?>

                                                </span>
                                                <span class="asset-sub">
                                                    <?php echo e($ativo->area->name ?? ($ativo->etiqueta ?? 'Sem área associada')); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <span class="category-badge">
                                                    <?php echo e($ativo->categoria->name ?? 'Sem categoria'); ?>

                                                </span>
                                            </td>
                                            <td>
                                                <?php
                                                    $estado = strtolower(trim($ativo->estado ?? ''));
                                                    $statusClass =
                                                        $estado === 'ativo' ||
                                                        $estado === 'disponível' ||
                                                        $estado === 'disponivel' ? 'status-active'
                                                            : ($estado === 'inativo'  ? 'status-inactive'    : 'status-warning');
                                                ?>

                                                <span class="status-chip <?php echo e($statusClass); ?>">
                                                    <i
                                                        class="<?php echo e($statusClass === 'status-active'
                                                            ? 'ri-checkbox-circle-fill'
                                                            : ($statusClass === 'status-inactive'
                                                                ? 'ri-close-circle-fill'
                                                                : 'ri-loader-4-fill')); ?>"></i>
                                                    <?php echo e($ativo->estado ?? 'Em uso'); ?>

                                                </span>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                        <tr>
                                            <td colspan="3" class="text-center py-4 text-muted">
                                                Nenhum ativo registado até ao momento.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="table-footer-link">
                            <a href="<?php echo e(route('ativos.index')); ?>" class="card-actions-link">
                                Ver todos <i class="ri-arrow-right-line align-middle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>


            <div class="col-xxl-4 col-xl-5">
                <div class="card dashboard-panel-card chart-dark-card h-100 mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-bar-chart-box-line"></i> Performance</div>
                            <h5 class="card-title">Rentabilização</h5>
                            <p class="panel-subtitle">Comparação entre receita gerada e custo por categoria.</p>
                        </div>
                        <span class="roi-badge"><i class="ri-arrow-up-line"></i> ROI
                            <?php echo e(number_format($roiRent, 1, ',', '.')); ?>%</span>
                    </div>

                    <div class="card-body">
                        <div id="rentabilizacao-chart" style="min-height: 290px;"></div>

                        <div class="mini-summary">
                            <div class="mini-summary-card">
                                <span>Melhor categoria</span>
                                <strong><?php echo e(optional($melhorCategoria)->categoria ?? 'Sem dados'); ?></strong>
                            </div>
                            <div class="mini-summary-card">
                                <span>Maior margem</span>
                                <strong><?php echo e(number_format($maiorMargem, 2, ',', '.')); ?> Kz</strong>
                            </div>
                        </div>

                        <div class="text-end mt-3">
                            <a href="<?php echo e(route('rentabilizacaos.index')); ?>" class="card-actions-link">
                                Ver análise detalhada <i class="ri-arrow-right-line align-middle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xxl-4 col-xl-12">
                <div class="card dashboard-panel-card h-100 mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-tools-fill"></i> Operações</div>
                            <h5 class="card-title">Últimas Manutenções</h5>
                            <p class="panel-subtitle">Intervenções recentes registadas no sistema.</p>
                        </div>
                        <a href="<?php echo e(route('programas.index')); ?>" class="panel-action-icon">
                            <i class="ri-more-2-fill"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="maintenance-list">
                            <?php $__empty_1 = true; $__currentLoopData = $ultimasManutencoes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $manutencao): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="maintenance-item">
                                    <span class="maintenance-icon"><i class="ri-settings-3-line"></i></span>
                                    <div>
                                        <h6 class="maintenance-title">
                                            <?php echo e(optional($manutencao->ativo)->descricao ?? 'Ativo sem descrição'); ?></h6>
                                        <p class="maintenance-text">
                                            <?php echo e($manutencao->tipo_manutencao ?? 'Manutenção'); ?>

                                            <?php echo e($manutencao->data_programada ? 'em ' . \Illuminate\Support\Carbon::parse($manutencao->data_programada)->format('d/m/Y') : 'sem data programada'); ?>.
                                        </p>
                                        <span
                                            class="maintenance-tag <?php echo e(in_array($manutencao->status, ['Em Andamento', 'Vencida']) ? 'warning' : ''); ?>">
                                            <?php echo e($manutencao->status ?? 'Sem estado'); ?>

                                        </span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div class="maintenance-item">
                                    <span class="maintenance-icon"><i class="ri-checkbox-circle-line"></i></span>
                                    <div>
                                        <h6 class="maintenance-title">Sem manutenções registadas</h6>
                                        <p class="maintenance-text"> Ainda não existem intervenções recentes para
                                            apresentar. </p>
                                        <span class="maintenance-tag"> Monitorizado </span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="text-end mt-3">
                            <a href="<?php echo e(route('programas.index')); ?>" class="card-actions-link">
                                Ver todos <i class="ri-arrow-right-line align-middle"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card dashboard-panel-card mb-0">
                    <div class="card-header d-flex align-items-start justify-content-between">
                        <div>
                            <div class="panel-kicker"><i class="ri-flashlight-line"></i> Produtividade</div>
                            <h5 class="card-title">Ações Rápidas</h5>
                            <p class="panel-subtitle">Atalhos para as operações mais frequentes do sistema.</p>
                        </div>
                        <a href="<?php echo e(route('ativos.index')); ?>" class="card-actions-link">
                            Ver todos <i class="ri-arrow-right-line align-middle"></i>
                        </a>
                    </div>

                    <div class="card-body">
                        <div class="quick-actions">
                            <a href="<?php echo e(route('ativos.create')); ?>" class="quick-action-btn quick-blue">
                                <span class="quick-action-icon"><i class="ri-add-line"></i></span>
                                <span class="quick-action-text">
                                    <strong>Novo Ativo</strong>
                                    <span>Registar património</span>
                                </span>
                            </a>

                            <a href="<?php echo e(route('compras.index')); ?>" class="quick-action-btn quick-green">
                                <span class="quick-action-icon"><i class="ri-shopping-cart-2-line"></i></span>
                                <span class="quick-action-text">
                                    <strong>Nova Compra</strong>
                                    <span>Adicionar aquisição</span>
                                </span>
                            </a>

                            <a href="<?php echo e(route('programas.index')); ?>" class="quick-action-btn quick-yellow">
                                <span class="quick-action-icon"><i class="ri-tools-line"></i></span>
                                <span class="quick-action-text">
                                    <strong>Registar Manutenção</strong>
                                    <span>Criar intervenção</span>
                                </span>
                            </a>

                            <a href="<?php echo e(route('movimentacaos.index')); ?>" class="quick-action-btn quick-indigo">
                                <span class="quick-action-icon"><i class="ri-repeat-line"></i></span>
                                <span class="quick-action-text">
                                    <strong>Nova Movimentação</strong>
                                    <span>Transferir ativo</span>
                                </span>
                            </a>

                            <a href="<?php echo e(route('rentabilizacaos.index')); ?>" class="quick-action-btn quick-dark">
                                <span class="quick-action-icon"><i class="ri-bar-chart-grouped-line"></i></span>
                                <span class="quick-action-text">
                                    <strong>Rentabilização</strong>
                                    <span>Análises e acompanhamento</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script src="<?php echo e(URL::asset('build/libs/apexcharts/apexcharts.min.js')); ?>"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const ativosCategoriaSeries = <?php echo json_encode($ativosCategoriaSeries->values(), 15, 512) ?>;
            const ativosCategoriaLabels = <?php echo json_encode($ativosCategoriaLabels->values(), 15, 512) ?>;
            const dashboardColors = <?php echo json_encode($dashboardColors, 15, 512) ?>;
            const custosLabels = <?php echo json_encode($custosLabels->values(), 15, 512) ?>;
            const custosSeries = <?php echo json_encode($custosSeries->values(), 15, 512) ?>;
            const rentCategorias = <?php echo json_encode($rentCategorias->values(), 15, 512) ?>;
            const rentReceita = <?php echo json_encode($rentReceita->values(), 15, 512) ?>;
            const rentCusto = <?php echo json_encode($rentCusto->values(), 15, 512) ?>;

            if (document.querySelector('#ativos-categoria-chart')) {
                const donutSeries = ativosCategoriaSeries.length ? ativosCategoriaSeries : [1];
                const donutLabels = ativosCategoriaLabels.length ? ativosCategoriaLabels : ['Sem dados'];

                new ApexCharts(document.querySelector('#ativos-categoria-chart'), {
                    chart: {
                        type: 'donut',
                        height: 265,
                        toolbar: {
                            show: false
                        }
                    },
                    series: donutSeries,
                    labels: donutLabels,
                    dataLabels: {
                        enabled: ativosCategoriaSeries.length > 0,
                        formatter: function(val) {
                            return Math.round(val) + '%';
                        },
                        style: {
                            fontSize: '12px',
                            fontWeight: 700
                        }
                    },
                    plotOptions: {
                        pie: {
                            donut: {
                                size: '70%',
                                labels: {
                                    show: true,
                                    name: {
                                        show: true,
                                        color: '#64748b'
                                    },
                                    value: {
                                        show: true,
                                        fontSize: '26px',
                                        fontWeight: 900,
                                        color: '#0f172a',
                                        formatter: function(value) {
                                            return ativosCategoriaSeries.length ? value : '0';
                                        }
                                    },
                                    total: {
                                        show: true,
                                        label: 'Total',
                                        color: '#64748b',
                                        formatter: function(w) {
                                            if (!ativosCategoriaSeries.length) {
                                                return '0';
                                            }
                                            return w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                        }
                                    }
                                }
                            }
                        }
                    },
                    legend: {
                        show: false
                    },
                    stroke: {
                        width: 4,
                        colors: ['#fff']
                    },
                    colors: dashboardColors
                }).render();
            }

            if (document.querySelector('#custos-manutencao-chart')) {
                new ApexCharts(document.querySelector('#custos-manutencao-chart'), {
                    chart: {
                        type: 'area',
                        height: 300,
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false
                        }
                    },
                    series: [{
                        name: 'Custo',
                        data: custosSeries.length ? custosSeries : [0]
                    }],
                    xaxis: {
                        categories: custosLabels.length ? custosLabels : ['Sem dados'],
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: '#64748b',
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: '#64748b',
                                fontSize: '12px'
                            },
                            formatter: function(value) {
                                return value + ' Kz';
                            }
                        }
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    markers: {
                        size: 5,
                        strokeWidth: 0,
                        hover: {
                            size: 7
                        }
                    },
                    fill: {
                        type: 'gradient',
                        gradient: {
                            shadeIntensity: 1,
                            opacityFrom: 0.34,
                            opacityTo: 0.05,
                            stops: [0, 100]
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    colors: ['#2563eb'],
                    grid: {
                        borderColor: '#eef2f7',
                        strokeDashArray: 4,
                        padding: {
                            left: 8,
                            right: 8
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' Kz';
                            }
                        }
                    }
                }).render();
            }

            if (document.querySelector('#rentabilizacao-chart')) {
                new ApexCharts(document.querySelector('#rentabilizacao-chart'), {
                    chart: {
                        type: 'bar',
                        height: 290,
                        toolbar: {
                            show: false
                        }
                    },
                    series: [{
                            name: 'Receita',
                            data: rentReceita.length ? rentReceita : [0]
                        },
                        {
                            name: 'Custo',
                            data: rentCusto.length ? rentCusto : [0]
                        }
                    ],
                    xaxis: {
                        categories: rentCategorias.length ? rentCategorias : ['Sem dados'],
                        axisBorder: {
                            show: false
                        },
                        axisTicks: {
                            show: false
                        },
                        labels: {
                            style: {
                                colors: '#64748b',
                                fontSize: '12px'
                            }
                        }
                    },
                    yaxis: {
                        labels: {
                            style: {
                                colors: '#64748b',
                                fontSize: '12px'
                            }
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '46%',
                            borderRadius: 8,
                            borderRadiusApplication: 'end'
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'left',
                        fontSize: '13px',
                        labels: {
                            colors: '#475569'
                        }
                    },
                    colors: ['#2563eb', '#10b981'],
                    grid: {
                        borderColor: '#eef2f7',
                        strokeDashArray: 4
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + ' Kz';
                            }
                        }
                    }
                }).render();
            }
        });
    </script>
    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/dashboard/index.blade.php ENDPATH**/ ?>