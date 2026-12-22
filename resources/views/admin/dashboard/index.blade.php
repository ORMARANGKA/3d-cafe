@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-header">
        <div>
            <h1>Dashboard</h1>
            <div class="subtitle">Ringkasan pengelolaan menu 3D Cafe.</div>
        </div>
        @auth
            <div class="dashboard-greeting">Admin: {{ auth()->user()->name }}</div>
        @endauth
    </div>

    <section class="dashboard-section" aria-labelledby="dashboard-statistics-title">
        <h2 id="dashboard-statistics-title" class="dashboard-section-title">Ringkasan</h2>
        <div class="dashboard-grid">
            @include('admin.dashboard._stat-card', ['icon' => 'M', 'label' => 'Total Menu', 'value' => $statistics['total_menus']])
            @include('admin.dashboard._stat-card', ['icon' => 'K', 'label' => 'Total Kategori', 'value' => $statistics['total_categories']])
            @include('admin.dashboard._stat-card', ['icon' => 'V', 'label' => 'Total Varian Menu', 'value' => $statistics['total_variants']])
            @include('admin.dashboard._stat-card', ['icon' => 'T', 'label' => 'Menu Tersedia', 'value' => $statistics['available_menus']])
        </div>
    </section>

    <section class="dashboard-section" aria-labelledby="dashboard-quick-title">
        <h2 id="dashboard-quick-title" class="dashboard-section-title">Akses Cepat</h2>
        <div class="dashboard-quick-grid">
            @include('admin.dashboard._quick-action', ['route' => route('admin.menus.index'), 'label' => 'Kelola Menu'])
            @include('admin.dashboard._quick-action', ['route' => route('admin.categories.index'), 'label' => 'Kelola Kategori'])
        </div>
    </section>

    <style>
        .dashboard-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .dashboard-greeting {
            color: #777777;
            font-size: 14px;
        }

        .dashboard-section { margin-bottom: 22px; }
        .dashboard-section-title {
            margin: 0 0 10px;
            font-size: 18px;
        }

        .dashboard-grid,
        .dashboard-quick-grid {
            display: grid;
            gap: 12px;
        }

        .dashboard-grid {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }

        .dashboard-stat-card {
            min-height: 112px;
            display: flex;
            align-items: center;
            gap: 12px;
            background: #FFFFFF;
            border: 1px solid #D5D5D5;
            border-left: 4px solid #F4C542;
            padding: 14px;
        }

        .dashboard-stat-card__icon {
            width: 38px;
            height: 38px;
            flex: 0 0 38px;
            display: grid;
            place-items: center;
            background: #FFF8D8;
            color: #1D1D1B;
            border: 1px solid #1D1D1B;
            font-weight: 700;
        }

        .dashboard-stat-card__label {
            color: #777777;
            font-size: 14px;
        }

        .dashboard-stat-card__value {
            margin-top: 3px;
            color: #1D1D1B;
            font-size: 26px;
            line-height: 1;
            font-weight: 700;
        }

        .dashboard-quick-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .dashboard-quick-action {
            min-height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            background: #FFFFFF;
            border: 1px solid #1D1D1B;
            padding: 12px 14px;
            text-decoration: none;
        }

        .dashboard-quick-action:hover,
        .dashboard-quick-action:focus-visible {
            background: #FFF8D8;
            outline: 2px solid #1D1D1B;
            outline-offset: 1px;
        }

        .dashboard-quick-action__label { font-weight: 700; }
        .dashboard-quick-action__arrow { color: #1D1D1B; font-size: 20px; }

        @media (max-width: 1000px) {
            .dashboard-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 760px) {
            .dashboard-header { align-items: start; flex-direction: column; }
            .dashboard-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .dashboard-quick-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 430px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }
    </style>
@endsection
