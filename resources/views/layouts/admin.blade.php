<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - 3D Cafe</title>
    <style>
        :root {
            --bg: #f6f7f5;
            --surface: #ffffff;
            --text: #252923;
            --muted: #737970;
            --primary: #315c45;
            --primary-dark: #244633;
            --border: #e5e8e2;
            --danger: #b83232;
            --success-bg: #e9f5ec;
            --success-text: #246b3a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .admin-shell { min-height: 100vh; }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            width: 240px;
            padding: 28px 20px;
            background: #203b2c;
            color: white;
        }

        .brand {
            font-size: 21px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            color: #c5d2c7;
            font-size: 12px;
            margin-bottom: 38px;
        }

        .nav-label {
            color: #aebdaf;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 24px 0 10px;
        }

        .nav-link {
            display: block;
            color: #e8eee9;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .nav-link.active, .nav-link:hover {
            background: #365942;
        }

        .sidebar-bottom {
            position: absolute;
            left: 20px;
            right: 20px;
            bottom: 24px;
        }

        .logout-button {
            width: 100%;
            border: 1px solid #66816c;
            background: transparent;
            color: white;
            padding: 11px;
            border-radius: 8px;
            cursor: pointer;
        }

        .main {
            margin-left: 240px;
            padding: 34px;
            max-width: 1600px;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 30px;
        }

        h1 { font-size: 26px; margin: 0 0 7px; }
        .subtitle { color: var(--muted); font-size: 14px; }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .button {
            display: inline-block;
            border: 0;
            background: var(--primary);
            color: white;
            padding: 11px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        .button:hover { background: var(--primary-dark); }
        .button-secondary { background: #e9ede8; color: #303a31; }
        .button-danger { background: var(--danger); }

        .filters {
            display: grid;
            grid-template-columns: minmax(180px, 1.5fr) minmax(150px, 1fr) minmax(150px, 1fr) auto;
            gap: 12px;
            align-items: end;
        }

        .field { margin-bottom: 18px; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, select, textarea {
            width: 100%;
            border: 1px solid #d9ded7;
            border-radius: 8px;
            padding: 11px 12px;
            font: inherit;
            font-size: 14px;
            background: white;
            color: var(--text);
        }

        textarea { min-height: 110px; resize: vertical; }
        input:focus, select:focus, textarea:focus {
            outline: 2px solid #b8d0bd;
            border-color: var(--primary);
        }

        .error-text { color: var(--danger); font-size: 12px; margin-top: 6px; }
        .error-box {
            background: #fff0f0;
            border: 1px solid #f0caca;
            color: #8f2525;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .success-box {
            background: var(--success-bg);
            color: var(--success-text);
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .menu-photo {
            width: 58px;
            height: 48px;
            border-radius: 7px;
            object-fit: cover;
            background: #edf0eb;
        }

        .no-photo {
            width: 58px;
            height: 48px;
            display: grid;
            place-items: center;
            background: #edf0eb;
            color: #788176;
            border-radius: 7px;
            font-size: 10px;
        }

        .status {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 9px;
            font-size: 11px;
            font-weight: 600;
        }

        .status-available { background: #e8f4e9; color: #286b3a; }
        .status-unavailable { background: #fceaea; color: #a12e2e; }

        .actions { display: flex; gap: 7px; align-items: center; }
        .actions form { margin: 0; }

        .small-button {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 6px;
            text-decoration: none;
            border: 0;
            background: #edf0eb;
            color: #344337;
            cursor: pointer;
            font-size: 12px;
        }

        .small-button.danger { background: #fceaea; color: #a12e2e; }
        .pagination { margin-top: 20px; }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0 20px;
        }

        .full-width { grid-column: 1 / -1; }

        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .checkbox-row input { width: auto; }
        .checkbox-row label { margin: 0; }

        .current-photo {
            width: 150px;
            height: 110px;
            object-fit: cover;
            border-radius: 8px;
            display: block;
            margin-bottom: 10px;
        }

        .form-actions { display: flex; gap: 10px; margin-top: 22px; }

        @media (max-width: 850px) {
            .sidebar { width: 190px; }
            .main { margin-left: 190px; padding: 24px 18px; }
            .filters { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 600px) {
            .sidebar {
                position: static;
                width: 100%;
                padding: 16px;
            }
            .brand-subtitle, .nav-label, .sidebar-bottom { display: none; }
            .brand { margin-bottom: 12px; }
            .nav-link { display: inline-block; margin: 0 4px 0 0; padding: 9px 12px; }
            .main { margin-left: 0; padding: 22px 14px; }
            .topbar { align-items: flex-start; }
            h1 { font-size: 22px; }
            .filters, .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: auto; }
            .card { padding: 16px; }
        }
    </style>
</head>
<body>
<div class="admin-shell">
    <aside class="sidebar">
        <div class="brand">3D CAFE</div>
        <div class="brand-subtitle">Management Dashboard</div>

        <div class="nav-label">Menu Utama</div>
        <a href="{{ route('admin.menus.index') }}"
           class="nav-link {{ request()->routeIs('admin.menus.*') ? 'active' : '' }}">
            Manajemen Menu
        </a>

        <div class="sidebar-bottom">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout-button" type="submit">Keluar dari Dashboard</button>
            </form>
        </div>
    </aside>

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
</body>
</html>