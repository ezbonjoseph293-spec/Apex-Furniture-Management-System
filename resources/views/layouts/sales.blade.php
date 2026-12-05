
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Apex Furniture Sales')</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #263238;
        }

        a { text-decoration: none; }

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
            transform: translateX(0);
            transition: transform .25s ease;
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

        .brand span { color: #d6aa55; }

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
            margin-top: auto;
            padding: 18px 20px;
            border-top: 1px solid rgba(255,255,255,.09);
        }

        .admin-info { margin-bottom: 14px; }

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

        h1 { margin: 0 0 8px; font-size: 27px; }
        .muted { color: #78838c; font-size: 14px; }

        .card {
            background: white;
            border-radius: 9px;
            padding: 24px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
            margin-bottom: 22px;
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

        .btn-primary { background: #bd9145; color: white; }
        .btn-dark { background: #263746; color: white; }
        .btn-danger { background: #b84242; color: white; }
        .btn-secondary { background: #e9edf0; color: #34434d; }

        .alert {
            padding: 13px 16px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .success { background: #e2f3e8; color: #23663a; }
        .error { background: #fbe8e8; color: #9d3030; }

        .table-wrap { overflow-x: auto; }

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
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            background: #e9edf0;
            color: #34434d;
        }

        .status-pending { background: #fff1d6; color: #8a5b10; }
        .status-confirmed { background: #e0edff; color: #245b9b; }
        .status-design { background: #eee5ff; color: #6741a5; }
        .status-production { background: #dff3f0; color: #216b60; }
        .status-completed { background: #e2f3e8; color: #23663a; }
        .status-cancelled { background: #fbe8e8; color: #9d3030; }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        input, select, textarea {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #dce1e5;
            border-radius: 5px;
            font-size: 14px;
            margin-top: 7px;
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

        .full-width { grid-column: 1 / -1; }
        .pagination { margin-top: 20px; }

        .menu-toggle {
            display: none;
            border: 0;
            background: none;
            font-size: 24px;
            cursor: pointer;
            color: #263746;
        }

        .sidebar-overlay { display: none; }

        @media(max-width: 850px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-area { margin-left: 0; }

            .menu-toggle { display: block; }

            .topbar {
                padding: 0 20px;
                gap: 15px;
            }

            .main-content { padding: 25px 20px; }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.45);
                z-index: 999;
            }
        }

        @media(max-width: 650px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: auto; }
            .main-content { padding: 22px 14px; }
            .card { padding: 17px; }
            h1 { font-size: 23px; }
            .topbar-user { display: none; }
        }
    </style>
</head>

<body>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand">APEX <span>FURNITURE</span></div>
        <div class="brand-subtitle">Sales Management</div>
    </div>

    <nav class="sidebar-nav">

        <div class="nav-label">Main</div>

        <a href="{{ route('sales.dashboard') }}"
           class="nav-link {{ request()->routeIs('sales.dashboard') ? 'active' : '' }}">
            <span class="nav-icon">⌂</span>
            Dashboard
        </a>

        <div class="nav-label">Sales Operations</div>

        <a href="{{ route('sales.orders.index') }}"
           class="nav-link {{ request()->routeIs('sales.orders.*') ? 'active' : '' }}">
            <span class="nav-icon">▤</span>
            Customer Orders
        </a>

    </nav>

    <div class="sidebar-footer">
        <div class="admin-info">
            <div class="admin-name">{{ auth()->user()->name }}</div>
            <div class="admin-role">Sales Manager</div>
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
                @yield('title', 'Apex Furniture Sales')
            </div>
        </div>

        <div class="topbar-user">
            Welcome,  {{ auth()->user()->name }}
        </div>
    </header>

    <main class="main-content">

        @if(session('success'))
            <div class="alert success">{{ session('success') }}</div>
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
