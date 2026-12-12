<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="twocolumn" data-layout-style="default"
    data-layout-position="fixed" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-layout-width="fluid">

<head>

    <meta charset="utf-8" />
    <title> Património </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
    <meta content="Themesbrand" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ URL::asset('build/images/favicon.ico') }}">
    @include('layouts.head-css')
</head>

<body>

    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('layouts.partials.topbar')

        @if(empty($hideSidebar))
            @include('layouts.partials.sidebar')
        @endif
        <!-- ============================================================== -->
        <!-- Start right Content here -->
        <!-- ============================================================== -->
        <div class="main-content">
            <div class="page-content">
                <!-- Start content -->
                <div class="container-fluid">
                    @yield('content')
                </div> <!-- content -->
            </div>
            @include('layouts.partials.footer')
        </div>
        <!-- ============================================================== -->
        <!-- End Right content here -->
        <!-- ============================================================== -->
    </div>
    <!-- END wrapper -->

    <!-- Right Sidebar -->
    @include('layouts.customizer')
    <!-- END Right Sidebar -->

    @auth
        <script>
            window.PatrimonioAcl = {
                permissions: @json(Auth::user()->isSuperAdmin() ? ['*'] : Auth::user()->getAllPermissions()->pluck('name')->values()),
                roles: @json(Auth::user()->roles->pluck('name')->values()),
                can(permission) {
                    return this.permissions.includes('*') || this.permissions.includes(permission);
                }
            };

            window.patrimonioStatusLabel = function (status) {
                const value = String(status || '').trim().toLowerCase();
                if (['active', 'activo'].includes(value)) return 'Activo';
                if (['block', 'inactivo', 'inativo'].includes(value)) return 'Inativo';
                return status || 'N/A';
            };

            window.patrimonioStatusValue = function (status) {
                const value = String(status || '').trim().toLowerCase();
                if (['active', 'activo'].includes(value)) return 'Active';
                if (['block', 'inactivo', 'inativo'].includes(value)) return 'Block';
                return status || '';
            };
        </script>
    @endauth

    @include('layouts.vendor-scripts')

    <script>
        window.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form').forEach(function (form) {
                const hasRequired = form.querySelector('[required]');
                if (hasRequired) {
                    form.classList.add('needs-validation');
                    form.setAttribute('novalidate', 'novalidate');
                }

                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, true);
            });

            document.querySelectorAll('input[type="number"]').forEach(function (input) {
                input.addEventListener('keydown', function (e) {
                    if (['e', 'E', '+', '-'].includes(e.key)) {
                        e.preventDefault();
                    }
                });
            });

            document.querySelectorAll('table').forEach(function (table) {
                if (table.id === 'ativoTable') return;
                const headCheck = table.querySelector('thead #checkAll');
                if (headCheck) {
                    const th = headCheck.closest('th');
                    if (th) {
                        th.innerHTML = 'Nº Ordem';
                        th.style.width = '90px';
                    }
                }
                table.querySelectorAll('tbody tr').forEach(function (row, index) {
                    const firstCell = row.children[0];
                    if (!firstCell) return;
                    const checkbox = firstCell.querySelector('input[type="checkbox"]');
                    if (checkbox) {
                        firstCell.classList.add('ordem-col');
                        firstCell.innerHTML = '<span class="fw-semibold">' + (index + 1) + '</span>';
                    }
                });
            });
            window.validatePatrimonioForm = function (formOrId) {
                const form = typeof formOrId === 'string' ? document.getElementById(formOrId) : formOrId;
                if (!form) return false;
                const isValid = form.checkValidity();
                form.classList.add('was-validated');
                if (!isValid) {
                    const firstInvalid = form.querySelector(':invalid');
                    firstInvalid?.focus();
                }
                return isValid;
            };

            window.resetPatrimonioValidation = function (formOrId) {
                const form = typeof formOrId === 'string' ? document.getElementById(formOrId) : formOrId;
                if (!form) return;
                form.classList.remove('was-validated');
            };

            document.addEventListener('click', function (event) {
                const button = event.target.closest('form button[type="button"]');
                if (!button) return;

                if (
                    button.hasAttribute('data-bs-dismiss') ||
                    button.classList.contains('btn-close') ||
                    button.classList.contains('remove-item-btn') ||
                    button.classList.contains('edit-item-btn') ||
                    button.classList.contains('view-item-btn') ||
                    button.id === 'edit-from-view-btn' ||
                    button.id === 'delete-record'
                ) {
                    return;
                }

                const form = button.closest('form');
                if (!form || !form.classList.contains('needs-validation')) return;

                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    form.classList.add('was-validated');
                    const firstInvalid = form.querySelector(':invalid');
                    firstInvalid?.focus();
                }
            }, true);

        });
    </script>

</body>

</html>
