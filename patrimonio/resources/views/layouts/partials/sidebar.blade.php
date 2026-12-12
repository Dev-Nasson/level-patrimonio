<div class="app-menu navbar-menu">
    <!-- LOGO -->
    <div class="navbar-brand-box">

        <!-- Dark Logo-->
        <a href="{{ route('dashboard') }}" class="logo logo-dark">

            <span class="logo-sm">
                <img src="{{ asset('build/images/logo-sm.png') }}" alt="" height="22">
            </span>

            <span class="logo-lg">
                <img src="{{ asset('build/images/logo-dark.png') }}" alt="" height="17">
            </span>

        </a>

        <!-- Light Logo-->
        <a href="{{ route('dashboard') }}" class="logo logo-light">

            <span class="logo-sm">
                <img src="{{ asset('build/images/logo-sm.png') }}" alt="" height="22">
            </span>

            <span class="logo-lg">
                <img src="{{ asset('build/images/logo-light.png') }}" alt="" height="17">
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

                @if (Auth::user()->isAdministrator())
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('dashboard') }}">
                            <i class="ri-home-8-line"></i> <span data-key="t-dashboards">Dashboard</span>
                        </a>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link menu-link" href="{{ route('profile.show') }}">
                            <i class="ri-user-3-line"></i> <span>O meu perfil</span>
                        </a>
                    </li>
                @endif

                @canany(['role.view', 'permission.view', 'user.view'])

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

                                            @can('role.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('roles.index') }}" class="nav-link"
                                                        data-key="t-main-calender"> Papeis </a>
                                                </li>
                                            @endcan

                                            @can('permission.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('permissions.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Permissões </a>
                                                </li>
                                            @endcan

                                        </ul>

                                    </div>

                                </li>

                                @can('user.view')
                                    <li class="nav-item">
                                        <a href="{{ route('users.index') }}" class="nav-link" data-key="t-users"> Usuários
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="{{ route('access-logs.index') }}" class="nav-link"> Registo de acessos
                                        </a>
                                    </li>
                                @endcan

                            </ul>
                        </div>

                    </li>
                @endcanany

                @canany(['ativo.view', 'categoria.view', 'subcategoria.view', 'marcarmodelo.view'])
                    {{-- Activos --}}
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

                                            @can('ativo.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('ativos.index') }}" class="nav-link"
                                                        data-key="t-main-calender"> Inventários
                                                    </a>
                                                </li>
                                            @endcan


                                            @can('categoria.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('categorias.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Categorias
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('subcategoria.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('subcategorias.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Subcategorias
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('marcarmodelo.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('marcarmodelos.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Marcas / Modelos
                                                    </a>
                                                </li>
                                            @endcan

                                        </ul>

                                    </div>

                                </li>

                            </ul>

                        </div>

                    </li>

                @endcanany

                @canany(['fornecedor.view', 'compra.view'])
                    {{-- Compras --}}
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

                                            @can('fornecedor.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('fornecedores.index') }}" class="nav-link"
                                                        data-key="t-main-calender"> Fornecedores
                                                    </a>
                                                </li>
                                            @endcan


                                            @can('compra.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('compras.index') }}" class="nav-link"
                                                        data-key="t-main-calender"> Registo de compras
                                                    </a>
                                                </li>
                                            @endcan

                                        </ul>

                                    </div>

                                </li>

                                {{-- <li class="nav-item">
                                <a href="{{ route('users.index') }}" class="nav-link" data-key="t-users"> Usuários
                                </a>
                            </li> --}}

                            </ul>
                        </div>

                    </li>

                @endcanany

                @can('programa.view')
                    {{-- Manutenção --}}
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

                                            @can('programa.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('programas.index') }}" class="nav-link"
                                                        data-key="t-main-calender"> Programas
                                                    </a>
                                                </li>
                                            @endcan

                                        </ul>

                                    </div>

                                </li>

                            </ul>
                        </div>

                    </li>

                @endcan

                {{-- Movimentações --}}
                @can('movimentacao.view')
                    <li class="nav-item" title="movimentação">
                        <a class="nav-link menu-link" href="{{ route('movimentacaos.index') }}" title="movimentação">
                            <i class="bx bx-sync"></i> <span data-key="t-dashboards">Movimentacao</span>
                        </a>
                    </li>
                @endcan

                {{-- Rentabilização --}}
                @can('rentabilizacao.view')
                    <li class="nav-item" title="rentabilizacao">
                        <a class="nav-link menu-link" title="rentabilizacao"
                            href="{{ route('rentabilizacaos.index') }}">
                            <i class="ri-money-dollar-circle-line"></i> <span
                                data-key="t-dashboards">Rentabilização</span>
                        </a>
                    </li>
                @endcan

                {{-- Racionalização --}}
                @can('racionalizacao.view')
                    <li class="nav-item" title="racionalizacao">
                        <a class="nav-link menu-link" title="racionalizacao"
                            href="{{ route('racionalizacaos.index') }}">
                            <i class="bx bx-bar-chart-alt"></i> <span data-key="t-dashboards">Racionalização</span>
                        </a>
                    </li>
                @endcan


                @can('relatorio.view')
                    <li class="nav-item" title="relatorios">
                        <a class="nav-link menu-link" title="relatorios" href="{{ route('relatorios.index') }}">
                            <i class="bx bx-file"></i> <span data-key="t-dashboards">Relatórios</span>
                        </a>
                    </li>
                @endcan

                @canany(['area.view', 'polo.view'])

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

                                            @can('area.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('areas.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Áreas
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('polo.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('polos.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Polos
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('area.view')
                                                <li class="nav-item">
                                                    <a href="{{ route('areas-por-polo.index') }}" class="nav-link"
                                                        data-key="t-month-grid"> Área por Polo
                                                    </a>
                                                </li>
                                            @endcan

                                        </ul>

                                    </div>

                                </li>

                            </ul>
                        </div>

                    </li>
                @endcanany

            </ul>
        </div>
        <!-- Sidebar -->
    </div>

    <div class="sidebar-background"></div>
</div>
