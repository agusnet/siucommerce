<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - SiuCommerce')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8fafc;
            min-height: 100vh;
        }
        .ms-sidebar {
            width: 245px;
            background-color: #0f172a;
            min-height: 100vh;
            flex-shrink: 0;
        }
        .ms-sidebar-brand,
        .ms-topbar {
            height: 60px;
        }
        .ms-sidebar-brand {
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
        }
        .ms-sidebar .nav-link {
            color: #94a3b8;
            border-radius: 0.5rem;
            padding: 0.6rem 0.9rem;
            font-size: 0.92rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }
        .ms-sidebar .nav-link:hover {
            background-color: #1e293b;
            color: #f8fafc;
        }
        .ms-sidebar .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
        }
        .ms-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="ms-sidebar d-none d-lg-flex flex-column">
            <a href="{{ route('admin.dashboard') }}" class="ms-sidebar-brand d-flex align-items-center gap-2 text-white text-decoration-none px-4">
                <i class="bi bi-bag-check-fill text-primary fs-4"></i>
                <span class="fs-5 fw-bold">SiuCommerce</span>
            </a>

            <div class="p-3 flex-grow-1">
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-grid-1x2"></i><span>Inicio</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                            <i class="bi bi-receipt"></i><span>Pedidos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                            <i class="bi bi-box-seam"></i><span>Productos</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                            <i class="bi bi-tags"></i><span>Categorías</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}" href="{{ route('admin.payment-methods.index') }}">
                            <i class="bi bi-credit-card"></i><span>Métodos de pago</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.shipping-methods.*') ? 'active' : '' }}" href="{{ route('admin.shipping-methods.index') }}">
                            <i class="bi bi-truck"></i><span>Métodos de envío</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                            <i class="bi bi-bar-chart-line"></i><span>Reportes</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}">
                            <i class="bi bi-gear"></i><span>Configuración</span>
                        </a>
                    </li>
                    <li class="nav-item mt-3 pt-3 border-top border-secondary border-opacity-25">
                        <a class="nav-link" href="{{ route('store.home') }}">
                            <i class="bi bi-shop"></i><span>Ver tienda pública</span>
                        </a>
                    </li>
                </ul>
            </div>
        </aside>

        <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0;">
            <header class="ms-topbar bg-white border-bottom px-4 d-flex align-items-center justify-content-between">
                <span class="fw-semibold text-secondary small text-uppercase">@yield('page_title', 'Administración')</span>

                <div class="dropdown">
                    <button class="btn btn-link text-dark text-decoration-none dropdown-toggle d-flex align-items-center gap-2 px-2 py-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle fs-5 text-primary"></i>
                        <span class="fw-medium small">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li>
                            <span class="dropdown-item-text small text-muted">{{ Auth::user()->email }}</span>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item small" href="{{ route('store.home') }}">
                                <i class="bi bi-shop me-2"></i>Ver tienda pública
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Cerrar sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="container-fluid px-4 py-4 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
