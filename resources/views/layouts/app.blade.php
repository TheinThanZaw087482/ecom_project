<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'E-commerce Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #111827;
            --muted: #6b7280;
            --accent: #f59e0b;
            --accent-2: #10b981;
            --bg: #f8f4ec;
            --panel: #ffffff;
            --sidebar: #0f172a;
            --sidebar-ink: #e2e8f0;
            --sidebar-active: #1e293b;
        }
        body {
            font-family: 'Space Grotesk', sans-serif;
            background: radial-gradient(circle at top left, #fff6e0, #f8f4ec 35%, #e9f3f1 100%);
            color: var(--ink);
        }
        .sidebar {
            min-height: 100vh;
            background: var(--sidebar);
            color: var(--sidebar-ink);
        }
        .sidebar .nav-link {
            color: var(--sidebar-ink);
            border-radius: 0.75rem;
            padding: 0.65rem 0.9rem;
            margin-bottom: 0.3rem;
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: var(--sidebar-active);
            color: #fff;
        }
        .content {
            padding: 2rem 2.5rem;
        }
        .card {
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
        }
        .stat-card {
            background: var(--panel);
        }
        .badge-soft {
            background: rgba(245, 158, 11, 0.18);
            color: #92400e;
        }
        .table thead th {
            color: var(--muted);
            font-weight: 600;
            border: 0;
        }
        .table tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }
        .navbar {
            background: transparent;
        }
        .search-input {
            background: #fff;
            border-radius: 999px;
            border: 1px solid #e2e8f0;
        }
        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: #111827;
            font-weight: 600;
        }
        .btn-accent:hover {
            background: #d97706;
            border-color: #d97706;
            color: #111827;
        }
        .chart-card {
            min-height: 320px;
        }
        .pill {
            border-radius: 999px;
            padding: 0.35rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .pill.success {
            background: rgba(16, 185, 129, 0.2);
            color: #065f46;
        }
        .pill.warning {
            background: rgba(245, 158, 11, 0.2);
            color: #92400e;
        }
        .pill.danger {
            background: rgba(239, 68, 68, 0.2);
            color: #991b1b;
        }
        .avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #f59e0b;
            color: #111827;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        @media (max-width: 991px) {
            .sidebar {
                min-height: auto;
            }
            .content {
                padding: 1.5rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 col-md-3 sidebar p-4">
            <div class="mb-4">
                <div class="h4 fw-bold text-white">Ecom Admin</div>
                <div class="text-muted small">Control center</div>
            </div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">Categories</a>
                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">Orders</a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">Customers</a>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">Reports</a>
                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.index') }}">Settings</a>
                <form method="post" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button class="nav-link border-0 bg-transparent text-start w-100" type="submit">Logout</button>
                </form>
            </nav>
        </aside>
        <main class="col-lg-10 col-md-9 content">
            <nav class="navbar mb-4">
                <form class="d-flex align-items-center gap-2" method="get">
                    <input class="form-control search-input" name="q" value="{{ request('q') }}" placeholder="Search here..." style="min-width: 240px;">
                </form>
                <div class="ms-auto d-flex align-items-center gap-3">
                    <button class="btn btn-light position-relative">
                        Notifications
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">3</span>
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
                            <span class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                            <span class="ms-2">{{ auth()->user()->name ?? 'Admin' }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('settings.index') }}">Settings</a></li>
                            <li>
                                <form method="post" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
@stack('scripts')
</body>
</html>
