<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">

        <!-- Dark Logo-->
        <a href="<?php echo e(route('dashboard')); ?>" class="logo logo-dark">

            <span class="logo-sm">
                <img src="<?php echo e(asset('build/images/logo-sm.png')); ?>" alt="" height="22">
            </span>

            <span class="logo-lg">
                <img src="<?php echo e(asset('build/images/logo-dark.png')); ?>" alt="" height="17">
            </span>

        </a>

        <!-- Light Logo-->
        <a href="<?php echo e(route('dashboard')); ?>" class="logo logo-light">

            <span class="logo-sm">
                <img src="<?php echo e(asset('build/images/logo-sm.png')); ?>" alt="" height="22">
            </span>

            <span class="logo-lg">
                <img src="<?php echo e(asset('build/images/logo-light.png')); ?>" alt="" height="17">
            </span>
        </a>

        <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
            id="vertical-hover">
            <i class="ri-record-circle-line"></i>
        </button>

    </div>

    <div id="scrollbar">

        <div class="container-fluid">

            <div id="two-column-menu"></div>

            <ul class="navbar-nav" id="navbar-nav">

                <li class="menu-title"><span data-key="t-menu">Menu</span></li>

                <li class="nav-item">
                    <a class="nav-link menu-link" href="<?php echo e(route('dashboard')); ?>">
                        <i class="ri-home-8-line"></i> <span data-key="t-dashboards">Dashboards</span>
                    </a>
                </li>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['role.view', 'permission.view', 'user.view'])): ?>

                    <li class="nav-item">

                        <a class="nav-link menu-link" href="#sidebarApps" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarApps">
                            <i class="ri-settings-5-line"></i> <span data-key="t-apps">Configurações</span>
                        </a>

                        <div class="collapse menu-dropdown" id="sidebarApps">

                            <ul class="nav nav-sm flex-column">

                                <li class="nav-item">

                                    <a href="#sidebarACL" class="nav-link" data-bs-toggle="collapse" role="button"
                                        aria-expanded="false" aria-controls="sidebarACL" data-key="t-calender">
                                        ACL
                                    </a>

                                    <div class="collapse menu-dropdown" id="sidebarACL">

                                        <ul class="nav nav-sm flex-column">

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('role.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('roles.index')); ?>" class="nav-link"
                                                        data-key="t-main-calender"> Papeis </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('permission.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('permissions.index')); ?>" class="nav-link"
                                                        data-key="t-month-grid"> Permissões </a>
                                                </li>
                                            <?php endif; ?>

                                        </ul>

                                    </div>

                                </li>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('user.view')): ?>
                                    <li class="nav-item">
                                        <a href="<?php echo e(route('users.index')); ?>" class="nav-link" data-key="t-users"> Usuários
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?php echo e(route('access-logs.index')); ?>" class="nav-link"> Registo de acessos
                                        </a>
                                    </li>
                                <?php endif; ?>

                            </ul>
                        </div>

                    </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['ativo.view', 'categoria.view', 'subcategoria.view', 'marcarmodelo.view'])): ?>
                    
                    <li class="nav-item">

                        <a class="nav-link menu-link" href="#sidebarAppsdois" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarApps">
                            <i class=" bx bx-clipboard"></i> <span data-key="t-apps">Activos</span>
                        </a>

                        <div class="collapse menu-dropdown" id="sidebarAppsdois">

                            <ul class="nav nav-sm flex-column">

                                <li class="nav-item">

                                    <a href="#sidebarAtivosMenu" class="nav-link" data-bs-toggle="collapse" role="button"
                                        aria-expanded="false" aria-controls="sidebarAtivosMenu" data-key="t-calender">
                                        Activos
                                    </a>

                                    <div class="collapse menu-dropdown" id="sidebarAtivosMenu">

                                        <ul class="nav nav-sm flex-column">

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('ativo.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('ativos.index')); ?>" class="nav-link"
                                                        data-key="t-main-calender"> Inventários
                                                    </a>
                                                </li>
                                            <?php endif; ?>


                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('categoria.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('categorias.index')); ?>" class="nav-link"
                                                        data-key="t-month-grid"> Categorias
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('subcategoria.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('subcategorias.index')); ?>" class="nav-link"
                                                        data-key="t-month-grid"> Subcategorias
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('marcarmodelo.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('marcarmodelos.index')); ?>" class="nav-link"
                                                        data-key="t-month-grid"> Marcas / Modelos
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                        </ul>

                                    </div>

                                </li>

                            </ul>

                        </div>

                    </li>

                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['fornecedor.view', 'compra.view'])): ?>
                    
                    <li class="nav-item">

                        <a class="nav-link menu-link" href="#sidebarApps3" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarApps">
                            <i class="ri-shopping-basket-line"></i> <span data-key="t-apps">Compras</span>
                        </a>


                        <div class="collapse menu-dropdown" id="sidebarApps3">

                            <ul class="nav nav-sm flex-column">

                                <li class="nav-item">

                                    <a href="#sidebarComprasMenu" class="nav-link" data-bs-toggle="collapse"
                                        role="button" aria-expanded="false" aria-controls="sidebarComprasMenu"
                                        data-key="t-calender">
                                        Compras
                                    </a>

                                    <div class="collapse menu-dropdown" id="sidebarComprasMenu">

                                        <ul class="nav nav-sm flex-column">

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('fornecedor.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('fornecedores.index')); ?>" class="nav-link"
                                                        data-key="t-main-calender"> Fornecedores
                                                    </a>
                                                </li>
                                            <?php endif; ?>


                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('compra.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('compras.index')); ?>" class="nav-link"
                                                        data-key="t-main-calender"> Registo de compras
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                        </ul>

                                    </div>

                                </li>

                                

                            </ul>
                        </div>

                    </li>

                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['programa.view', 'historico.view'])): ?>
                    
                    <li class="nav-item">

                        <a class="nav-link menu-link" href="#sidebarApps4" data-bs-toggle="collapse" role="button"
                            aria-expanded="false" aria-controls="sidebarApps" title="Manutenção">
                            <i class="bx bx-slider"></i> <span data-key="t-apps">Manutenções</span>
                        </a>

                        <div class="collapse menu-dropdown" id="sidebarApps4">

                            <ul class="nav nav-sm flex-column">

                                <li class="nav-item">

                                    <a href="#sidebarManutencoesMenu" class="nav-link" data-bs-toggle="collapse"
                                        role="button" aria-expanded="false" aria-controls="sidebarManutencoesMenu"
                                        data-key="t-calender">
                                        Manutenções
                                    </a>

                                    <div class="collapse menu-dropdown" id="sidebarManutencoesMenu">

                                        <ul class="nav nav-sm flex-column">

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('programa.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('programas.index')); ?>" class="nav-link"
                                                        data-key="t-main-calender"> Programas
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('historico.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('historicos.index')); ?>" class="nav-link"
                                                        data-key="t-main-calender"> Históricos
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                        </ul>

                                    </div>

                                </li>

                            </ul>
                        </div>

                    </li>

                <?php endif; ?>

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('movimentacao.view')): ?>
                    <li class="nav-item" title="movimentação">
                        <a class="nav-link menu-link" href="<?php echo e(route('movimentacaos.index')); ?>" title="movimentação">
                            <i class="bx bx-sync"></i> <span data-key="t-dashboards">Movimentacao</span>
                        </a>
                    </li>
                <?php endif; ?>

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('rentabilizacao.view')): ?>
                    <li class="nav-item" title="rentabilizacao">
                        <a class="nav-link menu-link" title="rentabilizacao"
                            href="<?php echo e(route('rentabilizacaos.index')); ?>">
                            <i class="ri-money-dollar-circle-line"></i> <span
                                data-key="t-dashboards">Rentabilização</span>
                        </a>
                    </li>
                <?php endif; ?>

                
                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('racionalizacao.view')): ?>
                    <li class="nav-item" title="racionalizacao">
                        <a class="nav-link menu-link" title="racionalizacao"
                            href="<?php echo e(route('racionalizacaos.index')); ?>">
                            <i class="bx bx-bar-chart-alt"></i> <span data-key="t-dashboards">Racionalização</span>
                        </a>
                    </li>
                <?php endif; ?>


                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('relatorio.view')): ?>
                    <li class="nav-item" title="relatorios">
                        <a class="nav-link menu-link" title="relatorios" href="<?php echo e(route('relatorios.index')); ?>">
                            <i class="bx bx-file"></i> <span data-key="t-dashboards">Relatórios</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->any(['area.view', 'polo.view'])): ?>

                    <li class="nav-item">

                        <a class="nav-link menu-link" href="#sidebarAppsaareapolo" data-bs-toggle="collapse"
                            role="button" aria-expanded="false" aria-controls="sidebarApps">
                            <i class="bx bx-award"></i> <span data-key="t-apps">Estrutura</span>
                        </a>

                        <div class="collapse menu-dropdown" id="sidebarAppsaareapolo">

                            <ul class="nav nav-sm flex-column">

                                <li class="nav-item">

                                    <div class=" menu-dropdown" id="sidebarAreaPoloMenu">

                                        <ul class="nav nav-sm flex-column">

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('area.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('areas.index')); ?>" class="nav-link"
                                                        data-key="t-month-grid"> Áreas
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('polo.view')): ?>
                                                <li class="nav-item">
                                                    <a href="<?php echo e(route('polos.index')); ?>" class="nav-link"
                                                        data-key="t-month-grid"> Polos
                                                    </a>
                                                </li>
                                            <?php endif; ?>

                                        </ul>

                                    </div>

                                </li>

                            </ul>
                        </div>

                    </li>
                <?php endif; ?>

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
<?php /**PATH C:\laragon\www\patrimonio\resources\views/layouts/partials/sidebar.blade.php ENDPATH**/ ?>