<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - 3D Cafe</title>
    <style>
        :root {
            --black: #1D1D1B;
            --white: #FFFFFF;
            --yellow: #F4C542;
            --off-white: #F5F4EF;
            --gray: #777777;
            --border: 2px solid var(--black);
            --border-light: 1px solid var(--black);
        }

        * {
            box-sizing: border-box;
            border-radius: 0 !important;
            font-family: "Times New Roman", Times, serif !important;
        }

        body {
            margin: 0;
            background: var(--off-white);
            color: var(--black);
            font-family: "Times New Roman", Times, serif;
        }

        body, button, input, select, textarea {
            font-size: 15px;
        }

        a { color: inherit; }

        .admin-shell { min-height: 100vh; }

        .sidebar {
            position: fixed;
            z-index: 40;
            inset: 0 auto 0 0;
            width: 210px;
            padding: 20px 14px;
            background: var(--black);
            color: var(--white);
            border-right: 2px solid var(--black);
        }

        .brand {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 3px;
        }

        .brand-subtitle {
            color: #CCCCCC;
            font-size: 12px;
            margin-bottom: 22px;
        }

        .nav-label {
            color: #CCCCCC;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 14px 0 7px;
        }

        .nav-link {
            display: block;
            color: var(--white);
            text-decoration: none;
            padding: 8px 9px;
            border: 1px solid transparent;
            margin-bottom: 4px;
            font-size: 15px;
        }

        .nav-link.active {
            background: var(--yellow);
            color: var(--black);
            border-left: 4px solid var(--black);
        }

        .nav-link:hover,
        .nav-link:focus-visible {
            background: var(--white);
            color: var(--black);
            border-color: var(--white);
            outline: none;
        }

        .nav-link.active:hover,
        .nav-link.active:focus-visible {
            background: var(--white);
            border-color: var(--black);
        }

        .sidebar-bottom {
            position: absolute;
            left: 14px;
            right: 14px;
            bottom: 14px;
        }

        .logout-button {
            width: 100%;
            background: var(--black);
            color: var(--white);
            border: 2px solid var(--white);
            padding: 7px 8px;
            cursor: pointer;
        }

        .logout-button:hover,
        .logout-button:focus-visible {
            background: var(--yellow);
            color: var(--black);
            border-color: var(--yellow);
        }

        .mobile-header { display: none; }

        .main {
            margin-left: 210px;
            width: auto !important;
            max-width: 1600px;
            padding: 22px 28px 32px;
        }

        .topbar {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        h1 {
            font-size: 28px;
            line-height: 1.05;
            margin: 0 0 4px;
        }

        h2 {
            font-size: 18px;
            line-height: 1.15;
        }

        .subtitle {
            color: var(--gray);
            font-size: 14px;
        }

        .card {
            background: var(--white);
            border: 1px solid #CFCFCF;
            padding: 16px;
            margin-bottom: 16px;
        }

        .button,
        .small-button {
            display: inline-block;
            border: 1px solid var(--black);
            background: var(--white);
            color: var(--black);
            min-height: 38px;
            padding: 8px 14px;
            text-decoration: none;
            font-size: 14px;
            line-height: 20px;
            cursor: pointer;
            text-align: center;
        }

        .small-button {
            min-width: 64px;
        }

        .button {
            background: var(--yellow);
        }

        .button:hover,
        .button:focus-visible,
        .small-button:hover,
        .small-button:focus-visible {
            background: var(--black);
            color: var(--white);
            outline: none;
        }

        .button-secondary {
            background: var(--white);
        }

        .button-secondary:hover,
        .button-secondary:focus-visible {
            background: var(--yellow);
            color: var(--black);
        }

        .button-danger,
        .small-button.danger {
            background: #FFFFFF;
            color: #A21D1D;
            border-color: #A21D1D;
        }

        .button-danger:hover,
        .button-danger:focus-visible,
        .small-button.danger:hover,
        .small-button.danger:focus-visible {
            background: #A21D1D;
            color: #FFFFFF;
        }

        .filters {
            display: grid;
            grid-template-columns: minmax(180px, 1.5fr) repeat(2, minmax(140px, 1fr)) auto;
            gap: 10px;
            align-items: end;
        }

        .field { margin-bottom: 12px; }

        .field label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        input,
        select,
        textarea {
            width: 100%;
            min-height: 40px;
            border: 1px solid var(--black);
            background: var(--white);
            color: var(--black);
            padding: 8px 10px;
            font: inherit;
        }

        textarea { min-height: 92px; resize: vertical; }

        input:focus,
        select:focus,
        textarea:focus {
            outline: 3px solid var(--yellow);
            outline-offset: 1px;
            border-color: var(--black);
        }

        .error-text { color: #A21D1D; font-size: 13px; margin-top: 4px; }

        .error-box,
        .success-box {
            border: 2px solid var(--black);
            padding: 9px 12px;
            margin-bottom: 14px;
        }

        .error-box { background: #FFFFFF; color: #A21D1D; }
        .success-box { background: var(--yellow); color: var(--black); }

        .table-wrap { overflow-x: auto; border: 1px solid var(--black); }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th,
        td {
            padding: 10px 12px;
            border-right: 1px solid #D7D7D7;
            border-bottom: 1px solid #D7D7D7;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: #EFEDE6;
            color: var(--black);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .35px;
            border-bottom: 1px solid var(--black);
        }

        th:last-child,
        td:last-child { border-right: 0; }

        tbody tr:hover { background: #FAF6E8; }

        .menu-photo,
        .no-photo {
            width: 52px;
            height: 44px;
        }

        .menu-photo {
            border: 1px solid var(--black);
            object-fit: cover;
        }

        .no-photo {
            display: grid;
            place-items: center;
            background: #E8E8E8;
            border: 1px solid var(--black);
            color: var(--gray);
            font-size: 10px;
        }

        .status {
            display: inline-block;
            border: 1px solid var(--black);
            padding: 3px 6px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-available { background: var(--yellow); }
        .status-unavailable { background: #E8E8E8; }

        .actions {
            display: flex;
            gap: 6px;
            align-items: center;
        }

        .actions form { margin: 0; }

        .pagination { margin-top: 14px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 16px;
        }

        .full-width { grid-column: 1 / -1; }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-row input { width: auto; }
        .checkbox-row label { margin: 0; }

        .current-photo {
            width: 150px;
            height: 110px;
            object-fit: cover;
            border: 2px solid var(--black);
            display: block;
            margin-bottom: 8px;
        }

        .form-actions { display: flex; gap: 8px; margin-top: 16px; }

        .sidebar-backdrop { display: none; }

        @media (max-width: 850px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 20px 18px 28px; }
            .filters { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 760px) {
            .mobile-header {
                position: sticky;
                top: 0;
                z-index: 35;
                display: flex;
                align-items: center;
                justify-content: space-between;
                min-height: 52px;
                padding: 8px 12px;
                background: var(--yellow);
                border-bottom: 2px solid var(--black);
            }

            .mobile-header strong { font-size: 18px; }

            .menu-toggle {
                border: 2px solid var(--black);
                background: var(--white);
                color: var(--black);
                padding: 6px 8px;
                cursor: pointer;
            }

            .sidebar {
                width: min(280px, 84vw);
                transform: translateX(-105%);
                transition: transform 180ms ease;
                box-shadow: 6px 0 0 rgba(29,29,27,.28);
            }

            .sidebar.is-open { transform: translateX(0); }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                z-index: 39;
                background: rgba(29,29,27,.48);
            }

            .sidebar-backdrop.is-open { display: block; }

            .main {
                margin-left: 0;
                padding: 18px 14px 26px;
            }

            .topbar {
                align-items: start;
                flex-direction: column;
                gap: 10px;
            }

            h1 { font-size: 24px; }

            .filters,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .full-width { grid-column: auto; }

            .card {
                padding: 12px;
            }

            .button,
            .small-button {
                min-height: 38px;
            }

            .actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body class="@yield('body_class')">
<div class="admin-shell">
    <header class="mobile-header">
        <strong>3D CAFE</strong>
        <button type="button" class="menu-toggle" aria-controls="admin-sidebar" aria-expanded="false">Menu</button>
    </header>

    <aside class="sidebar" id="admin-sidebar">
        <div class="brand">3D CAFE</div>
        <div class="brand-subtitle">Management Dashboard</div>

        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('admin.menus.index') }}"
           class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
            Manajemen Menu
        </a>
        <a href="{{ route('admin.all-menus.index') }}"
           class="nav-link {{ request()->routeIs('admin.all-menus.*') ? 'active' : '' }}">
            Semua Menu
        </a>
        <a href="{{ route('admin.categories.index') }}"
           class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            Pengaturan Kategori
        </a>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-button" type="submit">Keluar dari Dashboard</button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" aria-hidden="true"></div>

    <main class="main">
        @if (session('success'))
            <div class="success-box">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali data yang dimasukkan.</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script>
    const sidebar = document.getElementById('admin-sidebar');
    const sidebarBackdrop = document.querySelector('.sidebar-backdrop');
    const menuToggle = document.querySelector('.menu-toggle');

    function closeSidebar() {
        sidebar.classList.remove('is-open');
        sidebarBackdrop.classList.remove('is-open');
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    menuToggle?.addEventListener('click', () => {
        const isOpen = sidebar.classList.toggle('is-open');
        sidebarBackdrop.classList.toggle('is-open', isOpen);
        menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });

    sidebarBackdrop?.addEventListener('click', closeSidebar);
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') closeSidebar();
    });
</script>
</body>
</html>
