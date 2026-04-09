<?php $__env->startSection('title'); ?>
    Históricos de Manutenção
<?php $__env->stopSection(); ?>

<?php $__env->startSection('css'); ?>
    <link href="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.css')); ?>" rel="stylesheet" type="text/css" />

    <style>
        #showModalHistorico .modal-content {
            border: none;
            overflow: hidden;
            box-shadow: 0 1rem 3rem rgba(15, 23, 42, 0.18);
        }

        #showModalHistorico .modal-header {
            background: #1f2c3e;
        }

        #showModalHistorico .btn-close-white {
            filter: brightness(0) invert(1);
            opacity: .9;
        }

        .historico-summary-bar {
            background: linear-gradient(135deg, rgba(13, 110, 253, .08), rgba(32, 201, 151, .08));
            border: 1px solid rgba(13, 110, 253, .08);
            border-radius: 16px;
            padding: 1rem 1.1rem;
        }

        .historico-summary-id {
            font-size: .8rem;
            font-weight: 700;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .historico-summary-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1f2c3e;
        }

        .historico-view-card,
        .historico-view-image-card,
        .historico-description-box {
            background: #fff;
            border: 1px solid #e9edf5;
            border-radius: 14px;
            padding: 1rem;
            height: 100%;
        }

        .historico-view-card {
            transition: all .2s ease;
        }

        .historico-view-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .historico-view-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: #6c757d;
            margin-bottom: .35rem;
        }

        .historico-view-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1f2c3e;
            line-height: 1.4;
            word-break: break-word;
        }

        .historico-view-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid #e9edf5;
            background: #f8fafc;
            margin-bottom: 1rem;
        }

        .historico-description-box {
            min-height: 120px;
            line-height: 1.7;
            white-space: pre-line;
        }

        #historicoTable td.ativo {
            white-space: normal !important;
            word-break: break-word;
            overflow-wrap: anywhere;
            min-width: 280px;
            max-width: 420px;
            line-height: 1.45;
        }

        .historico-actions-cell {
            white-space: nowrap;
        }

        .historico-actions {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            flex-wrap: nowrap;
        }

        /* Ajustes de responsividade para os KPIs do topo */
        .kpi-container {
            width: 100%;
            justify-content: flex-end;
        }

        .kpi-card-modern {
            width: min(100%, 300px);
            min-width: 220px;
            max-width: 300px;
            flex: 1 1 240px;
            padding: 1rem;
        }

        .kpi-info {
            flex: 1 1 auto;
            min-width: 0;
        }

        .kpi-info h2 {
            font-size: clamp(1.5rem, 2.2vw, 2rem);
            line-height: 1.2;
            overflow-wrap: anywhere;
            word-break: break-word;
            margin-top: .35rem;
        }

        #custosTotais {
            font-size: clamp(1.35rem, 2vw, 1.85rem);
        }

        @media (max-width: 768px) {
            .kpi-container {
                justify-content: stretch;
            }

            .kpi-card-modern {
                max-width: 100%;
                flex-basis: 100%;
            }
        }
    </style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?> Listar <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?> Manutenção - Históricos <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <div class="row">
        <div class="col-lg-12">
            <div class="row align-items-center mb-4">
                <div class="col d-flex justify-content-end">
                    <div class="kpi-container d-flex gap-4 flex-wrap">
                        <div class="kpi-card-modern blue">
                            <div class="kpi-icon"><i class="ri-tools-line"></i></div>
                            <div class="kpi-info"><span>Total Manutenções</span><h2 id="totalManutencoes">0</h2></div>
                        </div>

                        <div class="kpi-card-modern green">
                            <div class="kpi-icon"><i class="ri-calendar-check-line"></i></div>
                            <div class="kpi-info"><span>Preventivas</span><h2 id="preventivas">0</h2></div>
                        </div>

                        <div class="kpi-card-modern red">
                            <div class="kpi-icon"><i class="ri-hammer-line"></i></div>
                            <div class="kpi-info"><span>Corretivas</span><h2 id="corretivas">0</h2></div>
                        </div>

                        <div class="kpi-card-modern purple">
                            <div class="kpi-icon"><i class="ri-money-dollar-circle-line"></i></div>
                            <div class="kpi-info"><span>Custos Totais</span><h2 id="custosTotais">0</h2></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="listjs-table" id="historicoList">
                        <div class="row g-4 mb-3">
                            <div class="col-sm-4">
                                <div class="search-box">
                                    <input type="text" class="form-control search" placeholder="Pesquisar...">
                                    <i class="ri-search-line search-icon"></i>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive table-card mt-3 mb-1">
                            <table class="table align-middle table-nowrap" id="historicoTable">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 90px;">Nº Ordem</th>
                                        <th class="d-none sort" data-sort="id">ID</th>
                                        <th class="sort" data-sort="ativo">Ativo</th>
                                        <th class="sort" data-sort="tipo">Tipo</th>
                                        <th class="sort" data-sort="tecnico">Técnico</th>
                                        <th class="sort" data-sort="data_conclusao">Data de Conclusão</th>
                                        <th class="sort" data-sort="custo">Custo</th>
                                        <th class="sort" data-sort="status">Estado</th>
                                        <th style="width: 120px;">Ações</th>
                                    </tr>
                                </thead>
                                <tbody class="list">
                                    <tr>
                                        <td class="ordem-col fw-semibold"></td>
                                        <td class="id d-none"></td>
                                        <td class="ativo"></td>
                                        <td class="tipo"></td>
                                        <td class="tecnico"></td>
                                        <td class="data_conclusao"></td>
                                        <td class="custo"></td>
                                        <td class="status"></td>
                                        <td class="action historico-actions-cell">
                                            <div class="historico-actions">
                                                <button class="btn btn-sm btn-success view-item-btn" type="button"
                                                    title="Visualizar" data-id="">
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

    <div class="modal fade" id="showModalHistorico" tabindex="-1" aria-labelledby="historicoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header p-3">
                    <div>
                        <h5 class="modal-title text-white mb-1" id="historicoModalLabel">Detalhes do histórico</h5>
                        <p class="mb-0 text-white-50 small" id="historico-modal-subtitle">
                            Visualização detalhada da manutenção concluída do ativo.
                        </p>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="historico-summary-bar mb-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div>
                                <div class="historico-summary-id" id="view-historico-codigo">HIST-0000</div>
                                <div class="historico-summary-title" id="view-historico-ativo-resumo">Ativo não informado</div>
                            </div>
                            <div id="view-historico-status-badge"></div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-lg-5">
                            <div class="historico-view-image-card">
                                <img src="<?php echo e(asset('build/images/placeholder.png')); ?>" alt="Imagem do ativo"
                                    class="historico-view-image" id="view-historico-image">

                                <div class="mb-3">
                                    <div class="historico-view-label">Etiqueta do ativo</div>
                                    <div class="historico-view-value" id="view-historico-etiqueta">-</div>
                                </div>

                                <div>
                                    <div class="historico-view-label">Descrição do ativo</div>
                                    <div class="historico-view-value" id="view-historico-descricao-ativo">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-7">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">ID do histórico</div>
                                        <div class="historico-view-value" id="view-historico-id">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Ativo</div>
                                        <div class="historico-view-value" id="view-historico-ativo">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Área</div>
                                        <div class="historico-view-value" id="view-historico-area">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Técnico responsável</div>
                                        <div class="historico-view-value" id="view-historico-tecnico">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Tipo de manutenção</div>
                                        <div class="historico-view-value" id="view-historico-tipo">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Frequência</div>
                                        <div class="historico-view-value" id="view-historico-frequencia">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Data programada</div>
                                        <div class="historico-view-value" id="view-historico-data-programada">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Data próxima</div>
                                        <div class="historico-view-value" id="view-historico-data-proxima">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Data de conclusão</div>
                                        <div class="historico-view-value" id="view-historico-data-conclusao">-</div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="historico-view-card">
                                        <div class="historico-view-label">Custo</div>
                                        <div class="historico-view-value" id="view-historico-custo">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="historico-view-label mb-2">Descrição</div>
                    <div class="historico-description-box" id="view-historico-descricao">
                        Sem descrição informada.
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
    <script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/sweetalert2/sweetalert2.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/patrimonio/historico/historico.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/manutencao/historico/index.blade.php ENDPATH**/ ?>