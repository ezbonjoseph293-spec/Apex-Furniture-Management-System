
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Designer Workspace | Apex Furniture')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #253044;
        }

        .app-shell {
            min-height: 100vh;
        }

        .sidebar {
            width: 255px;
            position: fixed;
            inset: 0 auto 0 0;
            background: #172337;
            color: white;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            padding: 0 12px 28px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .brand h2 {
            margin: 0;
            font-size: 21px;
            letter-spacing: .3px;
        }

        .brand p {
            margin: 7px 0 0;
            color: #aebbd0;
            font-size: 12px;
        }

        .sidebar-label {
            margin: 28px 12px 12px;
            color: #8998ae;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .sidebar-nav a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            color: #d5deeb;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: .2s ease;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: #26364c;
            color: white;
        }

        .sidebar-nav a.active {
            border-left: 3px solid #bd9145;
            padding-left: 9px;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            color: #bd9145;
            font-size: 16px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.12);
        }

        .sidebar-footer p {
            margin: 0 0 5px;
            padding: 0 10px;
            color: #ffffff;
            font-size: 13px;
            font-weight: bold;
        }

        .sidebar-footer .account-type {
            margin-bottom: 12px;
            color: #aebbd0;
            font-size: 11px;
            font-weight: normal;
        }

        .logout-button {
            width: 100%;
            padding: 11px 13px;
            background: #26364c;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 6px;
            color: white;
            cursor: pointer;
            font-size: 13px;
            text-align: left;
        }

        .logout-button:hover {
            background: #35465e;
        }

        .main-area {
            margin-left: 255px;
            min-height: 100vh;
        }

        .topbar {
            min-height: 75px;
            background: white;
            border-bottom: 1px solid #e5eaf0;
            padding: 16px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .topbar h1 {
            margin: 0;
            font-size: 18px;
            color: #253044;
        }

        .topbar-user {
            color: #718096;
            font-size: 13px;
        }

        .page-content {
            padding: 30px 32px;
            max-width: 1500px;
            margin: 0 auto;
        }

        .menu-toggle,
        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 850px) {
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
                background: none;
                border: none;
                color: #253044;
                font-size: 23px;
                cursor: pointer;
                padding: 4px 8px;
            }

            .topbar {
                justify-content: flex-start;
                padding: 15px 20px;
            }

            .topbar-user {
                margin-left: auto;
            }

            .page-content {
                padding: 24px 20px;
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 90;
            }
        }

        @media (max-width: 480px) {
            .topbar-user {
                display: none;
            }

            .page-content {
                padding: 20px 14px;
            }
        }

        .sidebar-footer {
            margin-top: auto;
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

    </style>

    @stack('styles')
</head>

<body>

<div class="app-shell">

    <aside class="sidebar" id="sidebar">

        <div class="brand">
            <h2>Apex Furniture</h2>
            <p>Designer Workspace</p>
        </div>

        <div class="sidebar-label">Workspace</div>

        <nav class="sidebar-nav">
            <a href="{{ route('designer.dashboard') }}"
               class="{{ request()->routeIs('designer.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">⌂</span>
                Dashboard
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="admin-info">
                <div class="admin-name">{{ auth()->user()->name }}</div>
                <div class="admin-role">Designer</div>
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
            <button type="button" class="menu-toggle" id="menuToggle"
                    aria-label="Toggle navigation">
                ☰
            </button>

            <h1>@yield('page-heading', 'Designer Dashboard')</h1>

            <span class="topbar-user">
               Welcome, {{ auth()->user()->name }}
            </span>
        </header>

        <main class="page-content">
            @yield('content')
        </main>

    </div>

</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menuToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('open');
        sidebarOverlay.classList.remove('show');
    }

    menuToggle.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        sidebarOverlay.classList.toggle('show');
    });

    sidebarOverlay.addEventListener('click', closeSidebar);
</script>

</body>
</html>
