<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DSL Inventory - @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <style>
        :root {
            --bg-main: #0A0E17;
            --bg-sidebar: #111827;
            --bg-card: #1A2332;
            --primary: #00E5FF;
            --secondary: #0066FF;
            --success: #00FF88;
            --danger: #FF4D6D;
            --text-main: #FFFFFF;
            --text-muted: #9CA3AF;
            --border-soft: rgba(255, 255, 255, 0.08);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top right, rgba(0, 101, 255, 0.15), transparent 35%), var(--bg-main);
            color: var(--text-main);
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 280px;
            background: var(--bg-sidebar);
            border-right: 1px solid var(--border-soft);
            padding: 22px 16px;
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1100;
            overflow-y: auto;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 12px;
            background: linear-gradient(135deg, rgba(0, 229, 255, 0.14), rgba(0, 102, 255, 0.12));
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 14px;
            padding: 14px 14px;
            margin-bottom: 18px;
        }

        .brand-logo {
            width: 68px;
            height: 68px;
            object-fit: contain;
            border-radius: 10px;
            background: rgba(0, 0, 0, 0.28);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 4px;
            flex-shrink: 0;
        }

        .brand-title {
            font-weight: 600;
            line-height: 1.2;
            color: var(--text-main);
            text-decoration: none;
        }

        .brand-sub {
            color: var(--text-muted);
            font-size: 12px;
        }

        .menu-label {
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.2px;
            font-size: 11px;
            font-weight: 700;
            padding: 0 10px;
            margin: 10px 0 8px;
        }

        .sidebar a {
            color: var(--text-muted);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 12px;
            border-radius: 10px;
            margin: 5px 6px;
            border: 1px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar a i {
            width: 18px;
            text-align: center;
        }

        .sidebar a:hover {
            color: var(--text-main);
            background: rgba(0, 229, 255, 0.09);
            border-color: rgba(0, 229, 255, 0.24);
            transform: translateX(2px);
        }

        .sidebar .active {
            color: var(--text-main);
            background: linear-gradient(90deg, rgba(0, 229, 255, 0.16), rgba(0, 102, 255, 0.16));
            border-color: rgba(0, 229, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 229, 255, 0.2);
        }

        .content {
            margin-left: 280px;
            width: calc(100% - 280px);
            padding: 28px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 16px;
            background: rgba(26, 35, 50, 0.74);
            border: 1px solid var(--border-soft);
            border-radius: 14px;
            margin-bottom: 20px;
            backdrop-filter: blur(4px);
        }

        .topbar-title {
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .topbar-sub {
            color: var(--text-muted);
            font-size: 12px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            color: var(--text-main);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.24);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 26px rgba(0, 0, 0, 0.32);
        }

        .card-header {
            border-bottom: 1px solid var(--border-soft);
            background: rgba(255, 255, 255, 0.02) !important;
            color: var(--text-main);
        }

        .page-title {
            font-size: 1.65rem;
            font-weight: 700;
            letter-spacing: 0.2px;
        }

        .text-muted {
            color: var(--text-muted) !important;
        }

        .form-control,
        .form-select,
        textarea {
            background: rgba(10, 14, 23, 0.9);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: var(--text-main);
            border-radius: 12px;
        }

        .form-control:focus,
        .form-select:focus,
        textarea:focus {
            background: rgba(10, 14, 23, 0.9);
            color: var(--text-main);
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 229, 255, 0.16);
        }

        .form-label {
            color: var(--text-main);
        }

        .btn {
            border: 0;
            border-radius: 12px;
            padding: 10px 16px;
            font-weight: 600;
            letter-spacing: 0.2px;
            transition: all 0.2s ease;
            box-shadow: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), #26b7ff);
            color: #ffffff !important;
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success), #0adf8b);
            color: #ffffff !important;
        }

        .btn-danger {
            background: linear-gradient(135deg, var(--danger), #ff6d73);
            color: #ffffff !important;
        }

        .btn-secondary {
            background: linear-gradient(135deg, #40546f, #2f435d);
            color: var(--text-main);
        }

        .btn-info {
            background: linear-gradient(135deg, #4dc8ff, #2980ff);
            color: #ffffff !important;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f2bc57, #f1a93e);
            color: #ffffff !important;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary:hover {
            box-shadow: 0 0 22px rgba(0, 229, 255, 0.45);
        }

        .btn-success:hover {
            box-shadow: 0 0 22px rgba(0, 255, 136, 0.4);
        }

        .btn-danger:hover {
            box-shadow: 0 0 22px rgba(255, 77, 109, 0.4);
        }

        .btn-outline-success,
        .btn-outline-danger,
        .btn-outline-primary {
            background: rgba(255, 255, 255, 0.05);
            color: var(--text-main);
            border: 1px solid var(--border-soft);
        }

        .btn-sm {
            border-radius: 10px;
            padding: 7px 11px;
            font-size: 12px;
        }

        .badge {
            border-radius: 10px;
            padding: 6px 10px;
            font-weight: 600;
        }

        .alert {
            border-radius: 12px;
            border: 1px solid var(--border-soft);
            color: var(--text-main);
        }

        .alert-success {
            background: rgba(0, 255, 136, 0.12);
            border-color: rgba(0, 255, 136, 0.4);
        }

        .alert-danger {
            background: rgba(255, 77, 109, 0.12);
            border-color: rgba(255, 77, 109, 0.35);
        }

        .table {
            color: var(--text-main);
            margin-bottom: 0;
        }

        .table th,
        .table td,
        table.dataTable thead th,
        table.dataTable tbody td,
        table.dataTable tbody tr {
            color: var(--text-main) !important;
        }

        .table a,
        table.dataTable a {
            color: var(--text-main) !important;
        }

        .table > :not(caption) > * > * {
            background-color: transparent;
            border-bottom-color: rgba(255, 255, 255, 0.08);
        }

        .table thead,
        .table-light {
            background: rgba(255, 255, 255, 0.04) !important;
            color: var(--text-main);
        }

        .table-hover tbody tr:hover {
            background: rgba(0, 229, 255, 0.08);
        }

        .dataTables_wrapper,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_processing,
        .dataTables_wrapper .dataTables_paginate {
            color: var(--text-muted) !important;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            background: rgba(10, 14, 23, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.14);
            color: var(--text-main);
            border-radius: 10px;
            padding: 4px 8px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: var(--text-main) !important;
            border: 1px solid rgba(255, 255, 255, 0.12) !important;
            background: rgba(255, 255, 255, 0.03) !important;
            border-radius: 9px;
            margin: 0 2px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            color: #05111a !important;
            border: 1px solid transparent !important;
            background: linear-gradient(135deg, var(--primary), #26b7ff) !important;
        }

        .stat-card {
            overflow: hidden;
            position: relative;
        }

        .stat-card .card-body {
            position: relative;
            z-index: 1;
        }

        .stat-card::after {
            content: '';
            position: absolute;
            inset: auto -40px -40px auto;
            width: 130px;
            height: 130px;
            border-radius: 50%;
            opacity: 0.22;
            filter: blur(2px);
        }

        .stat-icon {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 34px;
            line-height: 1.1;
            font-weight: 800;
            margin-top: 6px;
            color: var(--text-main);
            text-shadow: 0 0 18px rgba(0, 229, 255, 0.15);
        }

        .stat-cyan::after { background: var(--primary); }
        .stat-blue::after { background: var(--secondary); }
        .stat-green::after { background: var(--success); }
        .stat-red::after { background: var(--danger); }

        .stat-cyan .stat-icon { color: var(--primary); }
        .stat-blue .stat-icon { color: var(--secondary); }
        .stat-green .stat-icon { color: var(--success); }
        .stat-red .stat-icon { color: var(--danger); }

        @media (max-width: 991px) {
            .sidebar {
                position: static;
                width: 100%;
                border-right: 0;
                border-bottom: 1px solid var(--border-soft);
            }

            .content {
                margin-left: 0;
                width: 100%;
                padding: 18px;
            }

            .app-shell {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <div class="sidebar">
        <div class="brand-box">
            <img src="{{ asset('images/logo-dsl.png') }}" alt="DSL Logo" class="brand-logo" onerror="this.style.display='none'">
            <div>
                <a class="brand-title" href="{{ route('dashboard') }}">DSL Inventory</a>
                <div class="brand-sub">Denies Lighting Inventory</div>
            </div>
        </div>

        <div class="menu-label">Main Navigation</div>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard*') ? 'active' : '' }}">
            <i class="fa-solid fa-gauge-high"></i> Dashboard
        </a>
        <a href="{{ route('employees.index') }}" class="{{ request()->routeIs('employees.*') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i> Data Crew
        </a>
        <a href="{{ route('items.index') }}" class="{{ request()->routeIs('items.*') ? 'active' : '' }}">
            <i class="fa-solid fa-boxes-stacked"></i> Data Barang
        </a>
        <a href="{{ route('categories.index') }}" class="{{ request()->routeIs('categories.*') ? 'active' : '' }}">
            <i class="fa-solid fa-tags"></i> Kategori Barang
        </a>
        <a href="{{ route('incoming.index') }}" class="{{ request()->routeIs('incoming.*') ? 'active' : '' }}">
            <i class="fa-solid fa-arrow-trend-up"></i> Barang Masuk
        </a>
        <a href="{{ route('outgoing.index') }}" class="{{ request()->routeIs('outgoing.*') ? 'active' : '' }}">
            <i class="fa-solid fa-arrow-trend-down"></i> Barang Keluar
        </a>
        <a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
            <i class="fa-solid fa-file-lines"></i> Laporan
        </a>
    </div>

    <div class="content">
        <div class="topbar">
            <div>
                <div class="topbar-title">@yield('title')</div>
                <div class="topbar-sub">Lighting and show production inventory management</div>
            </div>
            <div class="text-muted">{{ now()->format('d M Y') }}</div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(isset($errors) && $errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Ada kesalahan:</strong>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
@stack('scripts')
</body>
</html>
