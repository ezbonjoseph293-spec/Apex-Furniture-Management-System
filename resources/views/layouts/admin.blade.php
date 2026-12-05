
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Apex Furniture Administration')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #263238;
        }

        a {
            text-decoration: none;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 255px;
            height: 100vh;
            background: #17232e;
            color: #fff;
            display: flex;
            flex-direction: column;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 27px 24px;
            border-bottom: 1px solid rgba(255,255,255,.09);
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            letter-spacing: .5px;
        }

        .brand span {
            color: #d6aa55;
        }

        .brand-subtitle {
            color: #aab5bd;
            font-size: 11px;
            margin-top: 7px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 22px 13px;
            flex: 1;
        }

        .nav-label {
            color: #8997a2;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 12px;
            margin: 17px 0 9px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            margin-bottom: 4px;
            border-radius: 6px;
            color: #c4cdd4;
            font-size: 13px;
            transition: .2s ease;
        }

        .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
        }

        .nav-link.active {
            background: #bd9145;
            color: #fff;
            font-weight: bold;
        }

        .nav-icon {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-footer {
            padding: 18px 20px;
            border-top: 1px solid rgba(255,255,255,.09);
        }

        .admin-info {
            margin-bottom: 14px;
        }

        .admin-name {
            font-size: 13px;
            font-weight: bold;
            color: #fff;
        }

        .admin-role {
            color: #9eabb5;
            font-size: 11px;
            margin-top: 5px;
        }

        .logout-button {
            width: 100%;
            padding: 11px;
            border: 1px solid rgba(255,255,255,.17);
            border-radius: 5px;
            background: transparent;
            color: #fff;
            text-align: left;
            cursor: pointer;
            font-size: 13px;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.08);
        }

        .main-area {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: #fff;
            border-bottom: 1px solid #e8ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .topbar-title {
            font-size: 15px;
            font-weight: bold;
            color: #263746;
        }

        .topbar-user {
            font-size: 13px;
            color: #78838c;
        }

        .main-content {
            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 32px 35px;
        }

        .page-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .muted {
            color: #78838c;
            font-size: 14px;
        }

        .card {
            background: #fff;
            border-radius: 9px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,.035);
            margin-bottom: 22px;
            border: 1px solid #edf0f2;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: 0;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }

        .btn-primary {
            background: #bd9145;
            color: white;
        }

        .btn-dark {
            background: #263746;
            color: white;
        }

        .btn-danger {
            background: #b84242;
            color: white;
        }

        .btn-secondary {
            background: #e9edf0;
            color: #34434d;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success {
            background: #e2f3e8;
            color: #23663a;
        }

        .error {
            background: #fbe8e8;
            color: #9d3030;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th, td {
            text-align: left;
            padding: 15px 12px;
            border-bottom: 1px solid #edf0f2;
            font-size: 14px;
        }

        th {
            color: #64717b;
            font-size: 12px;
            text-transform: uppercase;
        }

        .status {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .active {
            background: #e2f3e8;
            color: #23663a;
        }

        .inactive {
            background: #fbe8e8;
            color: #9d3030;
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .actions form {
            margin: 0;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dce1e5;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 7px;
        }

        textarea {
            min-height: 90px;
            resize: vertical;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0 20px;
        }

        .full-width {
            grid-column: 1 / -1;
        }

        .pagination {
            margin-top: 20px;
        }

        .menu-toggle {
            display: none;
            border: 0;
            background: none;
            font-size: 24px;
            cursor: pointer;
            color: #263746;
        }

        .sidebar-overlay {
            display: none;
        }

        
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid #edf0f2;
            border-radius: 9px;
            padding: 23px;
            box-shadow: 0 2px 10px rgba(0,0,0,.035);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0,0,0,.07);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .stat-label {
            color: #78838c;
            font-size: 13px;
            font-weight: 600;
        }

        .stat-indicator {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 14px;
        }

        .stat-indicator.gold {
            background: #f8f0e1;
            color: #bd9145;
        }

        .stat-indicator.green {
            background: #e2f3e8;
            color: #27834a;
        }

        .stat-indicator.red {
            background: #fbe8e8;
            color: #b84242;
        }

        .stat-indicator.blue {
            background: #e8f0fa;
            color: #3973ad;
        }

        .stat-card h2 {
            font-size: 30px;
            color: #263746;
            margin: 20px 0 7px;
        }

        .stat-card p {
            font-size: 12px;
            color: #89939b;
            margin: 0;
        }


    .employee-card-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 22px;
        flex-wrap: wrap;
    }

    .employee-card-heading h2 {
        font-size: 19px;
        margin: 0 0 7px;
        color: #263746;
    }

    .employee-card-heading p {
        margin: 0;
    }

    .employee-table {
        min-width: 650px;
    }

    .employee-table th {
        background: #f7f8fa;
        padding: 14px 15px;
    }

    .employee-table td {
        padding: 16px 15px;
    }

    .employee-table tbody tr:hover {
        background: #fafbfc;
    }

    .employee-identity {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .employee-avatar {
        width: 37px;
        height: 37px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f8f0e1;
        color: #a77b32;
        font-weight: bold;
    }

    .employee-identity strong {
        display: block;
        font-size: 13px;
        color: #263746;
        margin-bottom: 5px;
    }

    .employee-identity span {
        display: block;
        color: #89939b;
        font-size: 12px;
    }

    .empty-table {
        text-align: center;
        color: #78838c;
        padding: 30px !important;
    }

    @media(max-width: 600px) {
        .employee-card-heading {
            align-items: flex-start;
        }
    }



        @media(max-width: 1100px) {
            .dashboard-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 500px) {
            .dashboard-stats {
                grid-template-columns: 1fr;
            }
        }



        @media(max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform .25s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-area {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .topbar {
                padding: 0 20px;
                gap: 15px;
            }

            .main-content {
                padding: 25px 20px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 999;
            }
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width {
                grid-column: auto;
            }

            .main-content {
                padding: 22px 14px;
            }

            .card {
                padding: 17px;
            }

            h1 {
                font-size: 23px;
            }

            .topbar-user {
                display: none;
            }
        }
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand">APEX <span>FURNITURE</span></div>
        <div class="brand-subtitle">Management System</div>
    </div>

    <nav class="sidebar-nav">

        <div class="nav-label">Main</div>

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>

        <div class="nav-label">Management</div>

        <a href="{{ route('admin.employees.index') }}"
           class="nav-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
            <span class="nav-icon">♙</span>
            Employees
        </a>

        <a href="{{ route('admin.clients.index') }}"
           class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}">
            <span class="nav-icon">♧</span>
            Clients
        </a>

        <a href="{{ route('admin.categories.index') }}"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            Product Categories
        </a>

        <a href="{{ route('admin.product-lines.index') }}"
           class="nav-link {{ request()->routeIs('admin.product-lines.*') ? 'active' : '' }}">
            <span class="nav-icon">▣</span>
            Product Lines
        </a>

        <a href="{{ route('admin.materials.index') }}"
           class="nav-link {{ request()->routeIs('admin.materials.*') ? 'active' : '' }}">
            <span class="nav-icon">◈</span>
            Inventory
        </a>

        <div class="nav-label">Production</div>

        <a href="{{ route('admin.production-schedules.index') }}"
           class="nav-link {{ request()->routeIs('admin.production-schedules.*') ? 'active' : '' }}">
            <span class="nav-icon">▦</span>
            Production Schedules
        </a>

        <a href="{{ route('admin.designer-assignments.index') }}"
           class="nav-link {{ request()->routeIs('admin.designer-assignments.*') ? 'active' : '' }}">
            <span class="nav-icon">✎</span>
            Designer Assignments
        </a>

        <div class="nav-label">Reports</div>

        <a href="{{ route('admin.reports.daily-sales') }}"
           class="nav-link {{ request()->routeIs('admin.reports.daily-sales*') ? 'active' : '' }}">
            <span class="nav-icon">▥</span>
            Daily Sales
        </a>

        <a href="{{ route('admin.reports.production-pipeline') }}"
           class="nav-link {{ request()->routeIs('admin.reports.production-pipeline*') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            Production Pipeline
        </a>

        <a href="{{ route('admin.reports.unpaid-invoices') }}"
           class="nav-link {{ request()->routeIs('admin.reports.unpaid-invoices*') ? 'active' : '' }}">
            <span class="nav-icon">▧</span>
            Unpaid Invoices
        </a>

        <a href="{{ route('admin.reports.monthly-revenue') }}"
           class="nav-link {{ request()->routeIs('admin.reports.monthly-revenue*') ? 'active' : '' }}">
            <span class="nav-icon">▨</span>
            Monthly Revenue
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-name">{{ auth()->user()->name }}</div>
            <div class="admin-role">Administrator</div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">
                ⇥ &nbsp; Sign Out
            </button>
        </form>
    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="main-area">

    <header class="topbar">
        <div style="display:flex; align-items:center; gap:15px;">
            <button type="button" class="menu-toggle" id="menuToggle"
                    aria-label="Toggle navigation">
                ☰
            </button>

            <div class="topbar-title">
                @yield('title', 'Administrator Dashboard')
            </div>
        </div>

        <div class="topbar-user">
            Welcome, {{ auth()->user()->name }}
        </div>
    </header>

    <main class="main-content">

        @if(session('success'))
            <div class="alert success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert error">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('show');
    }

    menuToggle.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        overlay.classList.toggle('show');
    });

    overlay.addEventListener('click', closeSidebar);
</script>

</body>
</html>
