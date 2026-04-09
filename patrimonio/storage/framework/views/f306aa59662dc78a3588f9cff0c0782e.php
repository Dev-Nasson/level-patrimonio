<?php $__env->startSection('title', 'Relatórios'); ?>

<?php $__env->startSection('content'); ?>
    <?php $__env->startComponent('components.breadcrumb'); ?>
        <?php $__env->slot('li_1'); ?>
            Gestão de Património
        <?php $__env->endSlot(); ?>
        <?php $__env->slot('title'); ?>
            Relatórios
        <?php $__env->endSlot(); ?>
    <?php echo $__env->renderComponent(); ?>

    <style>
        .report-shell .card {
            border: 0;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .06);
        }

        .report-hero {
            background: linear-gradient(135deg, #18263a 0%, #223b59 100%);
            color: #fff;
            border-radius: 20px;
            padding: 1.4rem;
        }

        .report-hero .report-chip {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            padding: .4rem .75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, .12);
            color: rgba(255, 255, 255, .95);
            font-size: .78rem;
            margin-right: .5rem;
            margin-top: .45rem;
        }

        .filter-card {
            background: #fff;
        }

        .filter-card .section-title {
            font-size: .86rem;
            font-weight: 700;
            letter-spacing: .02em;
            color: #334155;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .filter-soft {
            background: #f8fafc;
            border: 1px solid #e9eef5;
            border-radius: 16px;
            padding: 1rem;
            height: 100%;
        }

        .summary-tile {
            border-radius: 18px;
            background: #fff;
            border: 1px solid #eef2f7;
            padding: 1rem 1.1rem;
            height: 100%;
        }

        .summary-tile .label {
            color: #64748b;
            font-size: .82rem;
            margin-bottom: .35rem;
        }

        .summary-tile .value {
            color: #0f172a;
            font-size: 1.25rem;
            font-weight: 700;
        }

        .report-badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            background: #eff6ff;
            color: #1d4ed8;
            padding: .35rem .7rem;
            font-size: .78rem;
            margin: 0 .5rem .5rem 0;
        }

        .table-report thead th {
            background: #f8fafc;
            color: #334155;
            font-size: .78rem;
            text-transform: uppercase;
            letter-spacing: .03em;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .table-report tbody td {
            vertical-align: top;
        }

        .table-report tbody td.report-assets-cell {
            line-height: 1.35;
        }

        .table-report tbody td.report-assets-cell .asset-item {
            display: block;
            margin-bottom: 8px;
        }

        .table-report tbody td.report-assets-cell .asset-item:last-child {
            margin-bottom: 0;
        }

        .sticky-actions {
            position: sticky;
            top: 88px;
        }

        .form-label.small-label {
            font-size: .79rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: .45rem;
        }

        @media (max-width: 991.98px) {
            .sticky-actions {
                position: static;
            }
        }
    </style>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-border-left alert-dismissible fade show" role="alert">
            <i class="ri-error-warning-line me-2 align-middle"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="report-shell">
        <div class="report-hero mb-4">
            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                <div>
                    <h4 class="mb-2 text-white"> Central de relatórios </h4>
                    <p class="mb-0 text-white-50">

                        Filtre por tipo, dia, semana, mês, ano, intervalo entre
                        datas e vários critérios operacionais antes
                        de visualizar ou exportar.

                    </p>

                    <div class="mt-2">
                        <span class="report-chip"><i class="ri-filter-3-line"></i> Filtros avançados</span>
                        <span class="report-chip"><i class="ri-file-pdf-line"></i> Visualizar PDF</span>
                        <span class="report-chip"><i class="ri-download-2-line"></i> Baixar PDF</span>
                    </div>

                </div>
                <div class="text-lg-end">
                    <div class="small text-white-50">Relatório selecionado</div>
                    <div class="fs-5 fw-semibold"><?php echo e($titulo); ?></div>
                    <div class="small text-white-50"><?php echo e($subtitulo); ?></div>
                </div>
            </div>
        </div>

        <div class="row g-4">

            <div class="col-xl-4">
                <div class="card filter-card sticky-actions">
                    <div class="card-body p-4">
                        <form method="GET" action="<?php echo e(route('relatorios.index')); ?>" id="relatorioFilterForm">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="mb-1"> Filtros do relatório </h5>
                                    <p class="text-muted mb-0 small">
                                        Consulta profissional
                                        com múltiplos critérios.
                                    </p>
                                </div>
                                <a href="<?php echo e(route('relatorios.index')); ?>" class="btn btn-soft-secondary btn-sm">Limpar</a>
                            </div>

                            <div class="filter-soft mb-3">
                                <div class="section-title">Configuração principal</div>
                                <div class="row g-3">


                                    <div class="col-12">
                                        <label class="form-label small-label">Tipo de relatório</label>
                                        <select class="form-select" name="tipo_relatorio" id="tipo_relatorio">
                                            <?php $__currentLoopData = $tiposRelatorio; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($key); ?>" <?php if(request('tipo_relatorio', 'ativos') === $key): echo 'selected'; endif; ?>>
                                                    <?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small-label">Pesquisar</label>
                                        <input type="text" class="form-control" name="search"
                                            value="<?php echo e(request('search')); ?>"
                                            placeholder="Etiqueta, descrição, fornecedor, técnico...">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Modo de data</label>
                                        <select class="form-select" name="modo_data" id="modo_data">
                                            <?php $__currentLoopData = $filterOptions['modos_data']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($key); ?>" <?php if(request('modo_data', 'todos') === $key): echo 'selected'; endif; ?>>
                                                    <?php echo e($label); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Limite de linhas</label>
                                        <input type="number" min="10" max="500" class="form-control"
                                            name="limite" value="<?php echo e(request('limite', 150)); ?>">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="dia">
                                        <label class="form-label small-label">Selecionar dia</label>
                                        <input type="date" class="form-control" name="data_dia"
                                            value="<?php echo e(request('data_dia')); ?>">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="semana">
                                        <label class="form-label small-label">Selecionar semana</label>
                                        <input type="week" class="form-control" name="semana_ref"
                                            value="<?php echo e(request('semana_ref')); ?>">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="mes">
                                        <label class="form-label small-label">Selecionar mês</label>
                                        <input type="month" class="form-control" name="mes_ref"
                                            value="<?php echo e(request('mes_ref')); ?>">
                                    </div>

                                    <div class="col-12 d-none" data-date-mode="ano">
                                        <label class="form-label small-label">Selecionar ano</label>
                                        <input type="number" min="2000" max="2100" class="form-control"
                                            name="ano_ref" value="<?php echo e(request('ano_ref', now()->year)); ?>">
                                    </div>

                                    <div class="col-md-6 d-none" data-date-mode="intervalo">
                                        <label class="form-label small-label">Data inicial</label>
                                        <input type="date" class="form-control" name="data_inicio"
                                            value="<?php echo e(request('data_inicio')); ?>">
                                    </div>

                                    <div class="col-md-6 d-none" data-date-mode="intervalo">
                                        <label class="form-label small-label">Data final</label>
                                        <input type="date" class="form-control" name="data_fim"
                                            value="<?php echo e(request('data_fim')); ?>">
                                    </div>

                                </div>
                            </div>

                            <div class="filter-soft mb-3">
                                <div class="section-title">Filtros operacionais</div>
                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Categoria</label>

                                        <select class="form-select" name="categoria_id">
                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $categorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $categoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($categoria->id); ?>" <?php if((string) request('categoria_id') === (string) $categoria->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($categoria->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>

                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Subcategoria</label>

                                        <select class="form-select" name="subcategoria_id">

                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $subcategorias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subcategoria): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($subcategoria->id); ?>" <?php if((string) request('subcategoria_id') === (string) $subcategoria->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($subcategoria->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </select>
                                    </div>


                                    <div class="col-md-6">
                                        <label class="form-label small-label">Marca</label>
                                        <select class="form-select" name="marca_id">
                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $marcas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $marca): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($marca->id); ?>" <?php if((string) request('marca_id') === (string) $marca->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($marca->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Área</label>
                                        <select class="form-select" name="area_id">
                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($area->id); ?>" <?php if((string) request('area_id') === (string) $area->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($area->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Fornecedor</label>
                                        <select class="form-select" name="fornecedor_id">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $fornecedores; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $fornecedor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($fornecedor->id); ?>" <?php if((string) request('fornecedor_id') === (string) $fornecedor->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($fornecedor->nome); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label">Responsável / Técnico</label>
                                        <select class="form-select" name="responsavel_id">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $responsaveis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $responsavel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($responsavel->id); ?>" <?php if((string) request('responsavel_id') === (string) $responsavel->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($responsavel->name); ?>

                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <div class="filter-soft mb-3">
                                <div class="section-title">Filtros avançados</div>

                                <div class="row g-3">

                                    <div class="col-md-6"
                                        data-report-target="ativos compras movimentacoes rentabilizacoes racionalizacoes programas">
                                        <label class="form-label small-label">Status</label>
                                        <select class="form-select" name="status" id="status_filter"
                                            data-selected="<?php echo e(request('status')); ?>">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label">Estado do ativo</label>
                                        <select class="form-select" name="estado">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $filterOptions['estado_ativos']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('estado') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label">Manutenção racionalizável</label>
                                        <select class="form-select" name="manutencao_racionalizavel">
                                            <option value="">Todos</option>
                                            <option value="1" <?php if(request('manutencao_racionalizavel') === '1'): echo 'selected'; endif; ?>>Sim</option>
                                            <option value="0" <?php if(request('manutencao_racionalizavel') === '0'): echo 'selected'; endif; ?>>Não</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="movimentacoes">
                                        <label class="form-label small-label">Área de origem</label>
                                        <select class="form-select" name="area_origem_id">
                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($area->id); ?>" <?php if((string) request('area_origem_id') === (string) $area->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($area->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="movimentacoes">
                                        <label class="form-label small-label">Área de destino</label>
                                        <select class="form-select" name="area_destino_id">
                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $areas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $area): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($area->id); ?>" <?php if((string) request('area_destino_id') === (string) $area->id): echo 'selected'; endif; ?>>
                                                    <?php echo e($area->name); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label">Tipo de rentabilização</label>
                                        <select class="form-select" name="tipo_rentabilizacao">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $filterOptions['tipos_rentabilizacao']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('tipo_rentabilizacao') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label">Período da rentabilização</label>
                                        <select class="form-select" name="periodo_rentabilizacao">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $filterOptions['periodos_rentabilizacao']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('periodo_rentabilizacao') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="racionalizacoes">
                                        <label class="form-label small-label">Estado da racionalização</label>
                                        <select class="form-select" name="estado_racionalizacao">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $filterOptions['status_racionalizacoes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('estado_racionalizacao') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="racionalizacoes">
                                        <label class="form-label small-label">Origem</label>
                                        <select class="form-select" name="origem_racionalizacao">
                                            <option value="">Todas</option>
                                            <?php $__currentLoopData = $filterOptions['origens_racionalizacao']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('origem_racionalizacao') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="programas historicos">
                                        <label class="form-label small-label">Tipo de manutenção</label>
                                        <select class="form-select" name="tipo_manutencao">
                                            <option value="">Todos</option>
                                            <?php $__currentLoopData = $filterOptions['tipos_manutencao']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('tipo_manutencao') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>

                                    <div class="col-md-6" data-report-target="programas">

                                        <label class="form-label small-label"> Prioridade </label>

                                        <select class="form-select" name="prioridade">
                                            <option value="">Todas</option>

                                            <?php $__currentLoopData = $filterOptions['prioridades']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($item); ?>" <?php if(request('prioridade') === $item): echo 'selected'; endif; ?>>
                                                    <?php echo e($item); ?></option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small-label"> Valor mínimo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_min"
                                            value="<?php echo e(request('valor_min')); ?>">
                                    </div>


                                    <div class="col-md-6">
                                        <label class="form-label small-label"> Valor máximo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_max"
                                            value="<?php echo e(request('valor_max')); ?>">
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label"> Valor atual mínimo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_atual_min"
                                            value="<?php echo e(request('valor_atual_min')); ?>">
                                    </div>

                                    <div class="col-md-6" data-report-target="ativos">
                                        <label class="form-label small-label"> Valor atual máximo </label>
                                        <input type="number" step="0.01" class="form-control" name="valor_atual_max"
                                            value="<?php echo e(request('valor_atual_max')); ?>">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label"> Receita mín. </label>
                                        <input type="number" step="0.01" class="form-control" name="receita_min"
                                            value="<?php echo e(request('receita_min')); ?>">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes programas historicos">
                                        <label class="form-label small-label"> Custo mín. </label>
                                        <input type="number" step="0.01" class="form-control" name="custo_min"
                                            value="<?php echo e(request('custo_min')); ?>">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label"> ROI mín.(%) </label>
                                        <input type="number" step="0.01" class="form-control" name="roi_min"
                                            value="<?php echo e(request('roi_min')); ?>">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label"> Receita máx. </label>
                                        <input type="number" step="0.01" class="form-control" name="receita_max"
                                            value="<?php echo e(request('receita_max')); ?>">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes programas historicos">
                                        <label class="form-label small-label"> Custo máx. </label>
                                        <input type="number" step="0.01" class="form-control" name="custo_max"
                                            value="<?php echo e(request('custo_max')); ?>">
                                    </div>

                                    <div class="col-md-4" data-report-target="rentabilizacoes">
                                        <label class="form-label small-label">ROI máx. (%)</label>
                                        <input type="number" step="0.01" class="form-control" name="roi_max"
                                            value="<?php echo e(request('roi_max')); ?>">
                                    </div>

                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="ri-search-line align-bottom me-1"></i> Gerar pré-visualização
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>

            <div class="col-xl-8">
                <div class="row g-3 mb-3">
                    <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-4">
                            <div class="summary-tile">
                                <div class="label"><?php echo e($item['label']); ?></div>
                                <div class="value"><?php echo e($item['value']); ?></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="card mb-3">
                    <div class="card-body p-4">
                        <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 align-items-lg-center">
                            <div>
                                <h5 class="mb-1"><?php echo e($titulo); ?></h5>
                                <p class="text-muted mb-0">
                                    <?php echo e($count); ?> registo(s) carregado(s) para a pré-visualização.
                                </p>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="<?php echo e(route('relatorios.pdf', array_merge(request()->query(), ['download' => 0]))); ?>"
                                    class="btn btn-outline-primary" target="_blank">
                                    <i class="ri-eye-line align-bottom me-1"></i> Visualizar PDF
                                </a>
                                <a href="<?php echo e(route('relatorios.pdf', array_merge(request()->query(), ['download' => 1]))); ?>"
                                    class="btn btn-primary">
                                    <i class="ri-download-2-line align-bottom me-1"></i> Baixar PDF
                                </a>
                            </div>
                        </div>

                        <?php if(!empty($active_filters)): ?>
                            <div class="mt-3">
                                <?php $__currentLoopData = $active_filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <span class="report-badge"><?php echo e($filter['label']); ?>: <?php echo e($filter['value']); ?></span>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0 table-report">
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
                                                <td class="<?php echo \Illuminate\Support\Arr::toCssClasses(['report-assets-cell' => $isCompraAssetsCell]); ?>">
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
                                            <td colspan="<?php echo e(count($columns)); ?>" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="ri-file-search-line fs-2 d-block mb-2"></i>
                                                    Nenhum registo encontrado para os filtros informados.
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>


<?php $__env->startSection('script'); ?>

    <script src="<?php echo e(URL::asset('build/libs/prismjs/prism.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.js/list.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/libs/list.pagination.js/list.pagination.min.js')); ?>"></script>
    <script src="<?php echo e(URL::asset('build/js/app.js')); ?>"></script>

    <script>

        document.addEventListener('DOMContentLoaded', function() {
            const tipoRelatorio = document.getElementById('tipo_relatorio');
            const modoData = document.getElementById('modo_data');
            const statusFilter = document.getElementById('status_filter');

            const statusMap = <?php echo json_encode([
                'ativos' => $filterOptions['status_ativos'],
                'compras' => $filterOptions['status_compras'],
                'movimentacoes' => $filterOptions['status_movimentacoes'],
                'rentabilizacoes' => $filterOptions['status_rentabilizacoes'],
                'racionalizacoes' => $filterOptions['status_racionalizacoes'],
                'programas' => $filterOptions['status_programas'],
            ]); ?>;

            function toggleDateModeFields() {
                const mode = modoData?.value || 'todos';
                document.querySelectorAll('[data-date-mode]').forEach((element) => {
                    element.classList.toggle('d-none', element.dataset.dateMode !== mode);
                });
            }

            function hydrateStatusOptions() {
                if (!statusFilter) return;
                const tipo = tipoRelatorio?.value || 'ativos';
                const selected = statusFilter.dataset.selected || statusFilter.value || '';
                const options = statusMap[tipo] || [];

                statusFilter.innerHTML = '<option value="">Todos</option>' + options.map((item) => {
                    const isSelected = selected === item ? ' selected' : '';
                    return `<option value="${item}"${isSelected}>${item}</option>`;
                }).join('');
            }

            function toggleReportFields() {
                const tipo = tipoRelatorio?.value || 'ativos';
                document.querySelectorAll('[data-report-target]').forEach((element) => {
                    const targets = (element.dataset.reportTarget || '').split(/\s+/).filter(Boolean);
                    element.classList.toggle('d-none', targets.length && !targets.includes(tipo));
                });
                hydrateStatusOptions();
            }

            tipoRelatorio?.addEventListener('change', function() {
                if (statusFilter) {
                    statusFilter.dataset.selected = '';
                }
                toggleReportFields();
            });
            modoData?.addEventListener('change', toggleDateModeFields);

            toggleDateModeFields();
            toggleReportFields();
        });
    </script>



<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\patrimonio\resources\views/pages/relatorios/index.blade.php ENDPATH**/ ?>