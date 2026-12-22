@extends('layouts.admin')

@section('title', 'Semua Menu')
@section('body_class', 'all-menus-page')

@section('content')
    <style>
        body.all-menus-page { background: #F5F4EF; color: #1D1D1B; }
        body.all-menus-page .sidebar { background: #1D1D1B; }
        body.all-menus-page .brand-subtitle, body.all-menus-page .nav-label { color: #CCCCCC; }
        body.all-menus-page .nav-link { color: #dedede; }
        body.all-menus-page .nav-link.active, body.all-menus-page .nav-link:hover { background: #F4C542; color: #1D1D1B; }
        body.all-menus-page .logout-button { border-color: #666666; }
        body.all-menus-page .main { max-width: none; }

        .all-menus-header {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }

        .all-menus-header h1 { color: #171717; letter-spacing: 0; }
        .all-menus-header .subtitle { color: #666666; font-size: 14px; }
        .menu-total { border: 1px solid #d5d5d5; background: #fff; color: #666; padding: 7px 10px; font-size: 13px; font-weight: 700; }

        .category-board {
            overflow-x: auto;
            padding: 8px;
            box-shadow: inset 0 0 0 1px #d5d5d5;
            background: #ececea;
        }

        .category-columns {
            display: flex;
            align-items: stretch;
            gap: 10px;
            width: max-content;
            min-width: 100%;
        }

        .category-column {
            flex: 0 0 230px;
            width: 230px;
            background: #fff;
            border: 2px solid #1D1D1B;
            box-shadow: 3px 3px 0 #1D1D1B;
            overflow: hidden;
        }

        .category-header {
            background: #1D1D1B;
            color: #FFFFFF;
            min-height: 46px;
            display: flex;
            align-items: center;
            padding: 10px 12px;
            border-bottom: 2px solid #1D1D1B;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .category-menu-list { list-style: none; margin: 0; padding: 6px 8px 8px; }

        .category-menu-list li + li { border-top: 1px solid #dedede; }

        .menu-name-button {
            width: 100%;
            border: 0;
            background: #fff;
            color: #171717;
            padding: 8px 8px;
            text-align: left;
            font: inherit;
            font-size: 15px;
            font-weight: 400;
            cursor: pointer;
            transition: background 140ms ease, color 140ms ease;
        }

        .menu-name-button:hover, .menu-name-button:focus-visible {
            background: #171717;
            color: #fff;
            outline: none;
        }

        .category-empty {
            color: #666;
            font-size: 13px;
            padding: 14px 10px;
        }

        .menu-detail-modal {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(23, 23, 23, .58);
        }

        .menu-detail-modal.is-open { display: flex; }

        .menu-detail-dialog {
            width: min(620px, 100%);
            max-height: 88vh;
            overflow-y: auto;
            border: 2px solid #171717;
            background: #fff;
            box-shadow: 5px 5px 0 rgba(29, 29, 27, .18);
            color: #171717;
            padding: 20px;
        }

        .menu-detail-heading {
            display: flex;
            align-items: start;
            justify-content: space-between;
            gap: 20px;
            border-bottom: 2px solid #171717;
            padding-bottom: 12px;
        }

        .menu-detail-heading h2 { margin: 0; font-size: 22px; }

        .menu-detail-close {
            border: 1px solid #171717;
            background: #fff;
            width: 36px;
            height: 36px;
            cursor: pointer;
            font-size: 22px;
        }

        .menu-detail-photo {
            width: 100%;
            max-height: 240px;
            object-fit: cover;
            display: block;
            margin-top: 18px;
            border: 1px solid #d5d5d5;
        }

        .menu-detail-section {
            display: grid;
            grid-template-columns: 130px 1fr;
            gap: 12px;
            padding-top: 12px;
            font-size: 14px;
        }

        .menu-detail-label { color: #666; font-weight: 800; }
        .menu-variants { margin: 0; padding: 0; list-style: none; }
        .menu-variants li { display: flex; justify-content: space-between; gap: 16px; border-bottom: 1px solid #eee; padding: 5px 0; }

        @media (max-width: 699px) {
            body.all-menus-page .main { width: 100%; }
            .all-menus-header { align-items: start; flex-direction: column; }
            .category-column { flex-basis: 220px; width: 220px; }
            .menu-detail-section { grid-template-columns: 110px 1fr; }
        }

        @media (max-width: 760px) {
            .category-board {
                max-width: calc(100vw - 28px);
            }

            .category-columns {
                display: grid;
                width: 100%;
                min-width: 0;
                gap: 10px;
            }

            .category-column {
                width: 100%;
                min-width: 0;
            }

            .menu-detail-modal {
                align-items: flex-end;
                padding: 14px;
            }

            .menu-detail-dialog {
                width: 100%;
                max-height: calc(100vh - 28px);
                padding: 16px;
            }
        }

        @media (max-width: 850px) and (min-width: 601px) {
            body.all-menus-page .main { width: auto; }
        }
    </style>

    <div class="all-menus-header">
        <div>
            <h1>SEMUA MENU</h1>
            <div class="subtitle">Daftar seluruh menu 3D Cafe.</div>
        </div>
        <div class="menu-total">Total: {{ $menuCount }} menu</div>
    </div>

    <div class="category-board" aria-label="Katalog menu berdasarkan kategori">
        <div class="category-columns">
            @forelse ($categories as $category)
                <section class="category-column">
                    <header class="category-header">{{ $category->name }}</header>
                    @if ($category->menus->isEmpty())
                        <div class="category-empty">Belum ada menu</div>
                    @else
                        <ul class="category-menu-list">
                            @foreach ($category->menus as $menu)
                                <li>
                                    <button type="button"
                                            class="menu-name-button"
                                            data-menu-id="{{ $menu->id }}"
                                            aria-haspopup="dialog">
                                        {{ $menu->name }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @empty
                <p>Tidak ada kategori.</p>
            @endforelse
        </div>
    </div>

    <div class="menu-detail-modal" id="menu-detail-modal" role="dialog" aria-modal="true" aria-labelledby="menu-detail-name">
        <div class="menu-detail-dialog">
            <div class="menu-detail-heading">
                <h2 id="menu-detail-name"></h2>
                <button type="button" class="menu-detail-close" aria-label="Tutup">&times;</button>
            </div>
            <img id="menu-detail-photo" class="menu-detail-photo" alt="" hidden>
            <div class="menu-detail-section">
                <div class="menu-detail-label">Kategori</div><div id="menu-detail-category"></div>
            </div>
            <div class="menu-detail-section">
                <div class="menu-detail-label">Deskripsi</div><div id="menu-detail-description"></div>
            </div>
            <div class="menu-detail-section">
                <div class="menu-detail-label">Harga</div><div id="menu-detail-price"></div>
            </div>
            <div class="menu-detail-section">
                <div class="menu-detail-label">Status</div><div id="menu-detail-status"></div>
            </div>
            <div class="menu-detail-section">
                <div class="menu-detail-label">Varian</div><div id="menu-detail-variants"></div>
            </div>
        </div>
    </div>

    <script>
        const allMenuData = @json($menuData);
        const modal = document.getElementById('menu-detail-modal');
        const dialog = modal.querySelector('.menu-detail-dialog');
        const menuById = new Map(allMenuData.map(menu => [String(menu.id), menu]));

        function formatPrice(value) {
            if (value === null || value === undefined || value === '') return 'Tidak tersedia';
            return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(Number(value));
        }

        function openMenuDetail(menuId) {
            const menu = menuById.get(String(menuId));
            if (!menu) return;

            document.getElementById('menu-detail-name').textContent = menu.name;
            document.getElementById('menu-detail-category').textContent = menu.category || 'Tidak tersedia';
            document.getElementById('menu-detail-description').textContent = menu.description || 'Tidak tersedia';
            document.getElementById('menu-detail-price').textContent = formatPrice(menu.price);
            document.getElementById('menu-detail-status').textContent = menu.is_available ? 'Tersedia' : 'Tidak tersedia';

            const photo = document.getElementById('menu-detail-photo');
            if (menu.photo_url) {
                photo.src = menu.photo_url;
                photo.alt = menu.name;
                photo.hidden = false;
            } else {
                photo.removeAttribute('src');
                photo.hidden = true;
            }

            const variantsContainer = document.getElementById('menu-detail-variants');
            variantsContainer.replaceChildren();
            if (menu.variants.length === 0) {
                variantsContainer.textContent = 'Tidak ada varian';
            } else {
                const list = document.createElement('ul');
                list.className = 'menu-variants';
                menu.variants.forEach(variant => {
                    const item = document.createElement('li');
                    const name = document.createElement('span');
                    const price = document.createElement('span');
                    name.textContent = `${variant.name}${variant.is_available ? '' : ' (Tidak tersedia)'}`;
                    price.textContent = formatPrice(variant.price);
                    item.append(name, price);
                    list.append(item);
                });
                variantsContainer.append(list);
            }

            modal.classList.add('is-open');
            modal.querySelector('.menu-detail-close').focus();
        }

        function closeMenuDetail() { modal.classList.remove('is-open'); }

        document.querySelectorAll('.menu-name-button').forEach(button => {
            button.addEventListener('click', () => openMenuDetail(button.dataset.menuId));
        });
        modal.querySelector('.menu-detail-close').addEventListener('click', closeMenuDetail);
        modal.addEventListener('click', event => { if (!dialog.contains(event.target)) closeMenuDetail(); });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) closeMenuDetail();
        });
    </script>
@endsection
