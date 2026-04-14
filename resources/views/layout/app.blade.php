<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventaris App</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.0.96/css/materialdesignicons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #eef2f7;
            font-family: 'Inter', sans-serif;
            color: #2d3748;
        }

        /* SIDEBAR */
        #layout-menu {
            width: 255px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
            background-color: #ffffff;
            border-right: 1px solid #dbe2ea;
        }

        /* BRAND */
        .app-brand-text {
            font-weight: 600;
            font-size: 18px;
            color: #2563eb;
        }

        /* HEADER */
        .menu-header {
            font-size: 11px;
            color: #9aa4b2;
            letter-spacing: 1px;
        }

        /* MENU */
        .menu-link {
            transition: all 0.2s ease;
        }

        .menu-link:hover {
            background-color: #edf4ff;
            color: #2563eb !important;
        }

        .menu-icon {
            font-size: 18px;
            color: #64748b;
        }

        /* ACTIVE */
        .menu-item.active>.menu-link {
            background-color: #2563eb;
            color: #ffffff !important;
        }

        .menu-item.active>.menu-link .menu-icon {
            color: #ffffff;
        }

        /* SUBMENU */
        .menu-sub {
            display: none;
        }

        .menu-item.open>.menu-sub {
            display: block;
        }

        .menu-sub .menu-link {
            font-size: 13px;
            color: #6b7280 !important;
        }

        .menu-sub .menu-link:hover {
            color: #2563eb !important;
        }

        /* CONTENT */
        .layout-content {
            margin-left: 255px;
            padding: 2rem;
        }

        /* DROPDOWN */
        .dropdown-arrow {
            transition: 0.2s;
        }

        .menu-item.open .dropdown-arrow {
            transform: rotate(180deg);
        }

        /* SMALL TOUCH */
        .menu-link {
            border-radius: 6px;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside id="layout-menu">

        <!-- BRAND -->
        <div class="text-center py-3 border-bottom">
            <span class="app-brand-text">Inventaris</span>
        </div>

        <ul class="list-unstyled px-2 mt-3">

            <!-- HOME -->
            <li class="menu-header px-3 mt-3 mb-2">Home</li>

            <li class="menu-item {{ Route::is('admin.dashboard') || Route::is('staff.dashboard') ? 'active' : '' }}">
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('staff.dashboard') }}"
                    class="menu-link d-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-dark">

                    <i class="menu-icon mdi mdi-home-outline"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- DATA -->
            <li class="menu-header px-3 mt-4 mb-2">Data</li>

            @if (auth()->user()->role === 'admin')
                <li class="menu-item {{ Route::is('category.index') ? 'active' : '' }}">
                    <a href="{{ route('category.index') }}"
                        class="menu-link d-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-dark">
                        <i class="menu-icon mdi mdi-tag-outline"></i>
                        <span>Categories</span>
                    </a>
                </li>

                <li class="menu-item {{ Route::is('item.index') ? 'active' : '' }}">
                    <a href="{{ route('item.index') }}"
                        class="menu-link d-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-dark">
                        <i class="menu-icon mdi mdi-cube-outline"></i>
                        <span>Items</span>
                    </a>
                </li>
            @endif

            <li class="menu-item {{ Route::is('lending.index') ? 'active' : '' }}">
                <a href="{{ route('lending.index') }}"
                    class="menu-link d-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-dark">
                    <i class="menu-icon mdi mdi-swap-horizontal"></i>
                    <span>Lendings</span>
                </a>
            </li>

            <!-- USERS -->
            <li class="menu-item mt-2">
                <a href="#"
                    class="menu-link d-flex align-items-center gap-2 px-3 py-2 text-decoration-none text-dark menu-toggle">

                    <i class="menu-icon mdi mdi-account-group-outline"></i>
                    <span>Users</span>
                    <i class="mdi mdi-chevron-down ms-auto dropdown-arrow"></i>
                </a>

                <ul class="menu-sub list-unstyled">

                    @if (auth()->user()->role === 'admin')
                        <li class="menu-item {{ Route::is('admin-account.index') ? 'active' : '' }}">
                            <a href="{{ route('admin-account.index') }}"
                                class="menu-link d-block px-5 py-2 text-decoration-none">
                                Admin
                            </a>
                        </li>
                    @endif

                    <li class="menu-item {{ Route::is('operator-account.index') ? 'active' : '' }}">
                        <a href="{{ route('operator-account.index') }}"
                            class="menu-link d-block px-5 py-2 text-decoration-none">
                            Operator
                        </a>
                    </li>
                </ul>
            </li>

        </ul>
    </aside>

    <!-- NAVBAR -->
    @include('layout.navbar')

    <!-- CONTENT -->
    <main class="layout-content">
        @yield('content')
    </main>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- TOGGLE -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuToggles = document.querySelectorAll('.menu-toggle');

            menuToggles.forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const parentItem = this.closest('.menu-item');
                    parentItem.classList.toggle('open');
                });
            });
        });
    </script>

</body>

</html>