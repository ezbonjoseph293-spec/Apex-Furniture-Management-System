
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Client Portal | Apex Furniture')</title>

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

        .app-layout {
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 255px;
            background: #172337;
            color: white;
            display: flex;
            flex-direction: column;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 27px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.09);
        }

        .sidebar-brand h2 {
            margin: 0;
            color: #ffffff;
            font-size: 21px;
        }

        .sidebar-brand p {
            margin: 7px 0 0;
            color: #aebbd0;
            font-size: 12px;
        }

        .sidebar-label {
            padding: 28px 24px 12px;
            color: #8291a9;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            padding: 0 13px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 14px;
            margin-bottom: 6px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 6px;
            font-size: 13px;
            transition: 0.2s;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: #263b59;
            color: #ffffff;
        }

        .sidebar-link.active {
            border-left: 3px solid #d6ad60;
            padding-left: 11px;
        }

        .sidebar-icon {
            width: 20px;
            text-align: center;
            color: #d6ad60;
            font-size: 16px;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 20px 18px;
            border-top: 1px solid rgba(255,255,255,0.09);
        }

        .client-info {
            margin-bottom: 15px;
        }

        .client-info strong {
            display: block;
            font-size: 13px;
            color: white;
            overflow-wrap: anywhere;
        }

        .client-info span {
            display: block;
            margin-top: 5px;
            color: #aebbd0;
            font-size: 11px;
        }

        .logout-button {
            width: 100%;
            padding: 11px 13px;
            background: rgba(220, 53, 69, 0.12);
            color: #ff9da6;
            border: 1px solid rgba(220, 53, 69, 0.2);
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
            text-align: left;
        }

        .logout-button:hover {
            background: #dc3545;
            color: white;
        }

        .main-area {
            min-height: 100vh;
            margin-left: 255px;
        }

        .topbar {
            height: 72px;
            padding: 0 35px;
            background: white;
            border-bottom: 1px solid #e5eaf0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
        }

        .topbar-title {
            font-size: 16px;
            font-weight: 700;
            color: #253044;
        }

        .topbar-subtitle {
            margin-top: 4px;
            color: #8290a3;
            font-size: 11px;
        }

        .topbar-right {
            color: #64748b;
            font-size: 12px;
        }

        .main-content {
            padding: 30px 35px;
            max-width: 1500px;
            margin: 0 auto;
        }

        .mobile-menu-button {
            display: none;
            border: none;
            background: #172337;
            color: white;
            border-radius: 5px;
            padding: 9px 12px;
            font-size: 18px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.25s ease;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .sidebar-overlay.open {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.45);
                z-index: 999;
            }

            .main-area {
                margin-left: 0;
            }

            .topbar {
                padding: 0 20px;
            }

            .main-content {
                padding: 25px 20px;
            }

            .mobile-menu-button {
                display: block;
            }
        }

        @media (max-width: 550px) {
            .topbar {
                height: 65px;
            }

            .topbar-right {
                display: none;
            }

            .main-content {
                padding: 20px 14px;
            }
        }

        .sidebar-bottom {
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
            overflow-wrap: anywhere;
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

<div class="app-layout">

    <aside class="sidebar" id="clientSidebar">

        <div class="sidebar-brand">
            <h2>Apex Furniture</h2>
            <p>Client Portal</p>
        </div>

        <div class="sidebar-label">My Workspace</div>

        <nav class="sidebar-nav">
            <a href="{{ route('client.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('client.dashboard') ? 'active' : '' }}">

                <span class="sidebar-icon">⌂</span>
                <span>Dashboard</span>
            </a>
        </nav>

    <div class="sidebar-bottom">
        <div class="admin-info">
            <div class="admin-name"> {{ auth()->user()->name }}</div>
            <div class="admin-role">Client</div>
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

                <button type="button"
                        class="mobile-menu-button"
                        id="mobileMenuButton"
                        aria-label="Open navigation">
                    ☰
                </button>

                <div>
                    <div class="topbar-title">@yield('page-title', 'Client Dashboard')</div>
                    <div class="topbar-subtitle">Apex Furniture Management System</div>
                </div>

            </div>

            <div class="topbar-right">
                Welcome, {{ auth()->user()->name }}
            </div>

        </header>

        <main class="main-content">
            @yield('content')
        </main>

    </div>

</div>

<script>
    const sidebar = document.getElementById('clientSidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuButton = document.getElementById('mobileMenuButton');

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.classList.add('open');
    }

    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.classList.remove('open');
    }

    menuButton.addEventListener('click', openSidebar);
    overlay.addEventListener('click', closeSidebar);
</script>

@stack('scripts')

</body>
</html>
