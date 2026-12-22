@extends('layouts.admin')

@section('title', 'Manajemen Menu')

@section('content')
    <div class="topbar">
        <div>
            <h1>Manajemen Menu</h1>
            <div class="subtitle">Kelola daftar menu yang ditampilkan kepada pengunjung.</div>
        </div>
        <a href="{{ route('admin.menus.create') }}" class="button">+ Tambah Menu</a>
    </div>

    <section class="card">
        <form action="{{ route('admin.menus.index') }}" method="GET" class="filters">
            <div class="field">
                <label for="q">Cari Menu</label>
                <input type="search" id="q" name="q"
                       value="{{ request('q') }}"
                       placeholder="Cari menu, kategori, varian, atau ketik sebagian kata...">
            </div>

            <div class="field">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((string) request('category_id') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="availability">Ketersediaan</label>
                <select name="availability" id="availability">
                    <option value="">Semua status</option>
                    <option value="available" @selected(request('availability') === 'available')>
                        Tersedia
                    </option>
                    <option value="unavailable" @selected(request('availability') === 'unavailable')>
                        Tidak tersedia
                    </option>
                </select>
            </div>

            <div class="field">
                <button type="submit" class="button">Terapkan</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="table-wrap menu-table-wrap menu-desktop-table">
            <table class="menu-table">
                <colgroup>
                    <col class="col-photo">
                    <col class="col-name">
                    <col class="col-category">
                    <col class="col-price">
                    <col class="col-variants">
                    <col class="col-status">
                    <col class="col-actions">
                </colgroup>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga Dasar</th>
                        <th>Varian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td>
                                @if ($menu->photo)
                                    <button type="button"
                                            class="menu-photo-preview-button"
                                            data-photo-preview="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                                            data-photo-name="{{ $menu->name }}"
                                            aria-label="Pratinjau foto {{ $menu->name }}">
                                    <img class="menu-photo"
                                         src="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                                         alt="{{ $menu->name }}">
                                    </button>
                                @else
                                    <div class="no-photo">Tanpa foto</div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $menu->name }}</strong>
                                @if ($menu->description)
                                    <div class="subtitle">
                                        {{ \Illuminate\Support\Str::limit($menu->description, 55) }}
                                    </div>
                                @endif
                            </td>
                            <td>{{ $menu->category->name }}</td>
                            <td>
                                @if ($menu->price !== null)
                                    Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                                @else
                                    <span class="subtitle">Melalui varian</span>
                                @endif
                            </td>
                            <td>{{ $menu->variants_count }}</td>
                            <td>
                                @if ($menu->is_available)
                                    <span class="status status-available">Tersedia</span>
                                @else
                                    <span class="status status-unavailable">Tidak tersedia</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.menus.edit', $menu) }}"
                                       class="small-button">Edit</a>

                                    <form action="{{ route('admin.menus.destroy', $menu) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}? Semua varian yang terkait juga akan terhapus. Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="small-button danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:30px;">
                                Tidak ada menu yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="menu-mobile-list">
            @forelse ($menus as $menu)
                <article class="menu-mobile-card">
                    <div class="menu-mobile-card__top">
                        @if ($menu->photo)
                            <button type="button"
                                    class="menu-mobile-photo-button"
                                    data-photo-preview="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                                    data-photo-name="{{ $menu->name }}"
                                    aria-label="Pratinjau foto {{ $menu->name }}">
                                <img class="menu-mobile-photo"
                                     src="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                                     alt="{{ $menu->name }}">
                            </button>
                        @else
                            <div class="menu-mobile-photo menu-mobile-photo--empty">Tanpa foto</div>
                        @endif
                        <div class="menu-mobile-heading">
                            <h3>{{ $menu->name }}</h3>
                            <div class="menu-mobile-category">{{ $menu->category->name }}</div>
                        </div>
                    </div>
                    @if ($menu->description)
                        <p class="menu-mobile-description">{{ \Illuminate\Support\Str::limit($menu->description, 90) }}</p>
                    @endif
                    <dl class="menu-mobile-meta">
                        <div>
                            <dt>Harga</dt>
                            <dd>
                                @if ($menu->price !== null)
                                    Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                                @else
                                    Melalui varian
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt>Varian</dt>
                            <dd>{{ $menu->variants_count }}</dd>
                        </div>
                        <div>
                            <dt>Status</dt>
                            <dd>
                                <span class="status {{ $menu->is_available ? 'status-available' : 'status-unavailable' }}">
                                    {{ $menu->is_available ? 'Tersedia' : 'Tidak tersedia' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                    <div class="menu-mobile-actions">
                        <a href="{{ route('admin.menus.edit', $menu) }}" class="small-button">Edit</a>
                        <form action="{{ route('admin.menus.destroy', $menu) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus menu {{ addslashes($menu->name) }}? Semua varian yang terkait juga akan terhapus. Tindakan ini tidak dapat dibatalkan.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="small-button danger">Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <p>Tidak ada menu yang ditemukan.</p>
            @endforelse
        </div>

        <div class="pagination">
            {{ $menus->links('vendor.pagination.admin') }}
        </div>
    </section>

    <div class="menu-photo-modal"
         id="menu-photo-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="menu-photo-modal-title"
         hidden>
        <div class="menu-photo-modal__dialog">
            <div class="menu-photo-modal__header">
                <h2 id="menu-photo-modal-title">Pratinjau Foto</h2>
                <button type="button"
                        class="menu-photo-modal__close"
                        aria-label="Tutup pratinjau foto">&times;</button>
            </div>
            <img class="menu-photo-modal__image" src="" alt="">
        </div>
    </div>

    <style>
        .menu-photo-preview-button,
        .menu-mobile-photo-button {
            border: 0;
            background: transparent;
            padding: 0;
            cursor: zoom-in;
        }

        .menu-photo-preview-button {
            width: 56px;
            height: 56px;
        }

        .menu-photo-modal {
            position: fixed;
            inset: 0;
            z-index: 100;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(29, 29, 27, .72);
        }

        .menu-photo-modal.is-open {
            display: flex;
        }

        .menu-photo-modal__dialog {
            width: min(560px, 100%);
            max-height: calc(100vh - 48px);
            overflow: auto;
            background: #FFFFFF;
            border: 2px solid #1D1D1B;
            padding: 14px;
            box-shadow: 6px 6px 0 rgba(29, 29, 27, .55);
        }

        .menu-photo-modal__header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 12px;
        }

        .menu-photo-modal__header h2 {
            margin: 0;
            font-size: 20px;
        }

        .menu-photo-modal__close {
            width: 38px;
            height: 38px;
            border: 1px solid #1D1D1B;
            background: #FFFFFF;
            color: #1D1D1B;
            font: inherit;
            font-size: 24px;
            line-height: 1;
            cursor: pointer;
        }

        .menu-photo-modal__image {
            width: 100%;
            max-height: min(70vh, 520px);
            display: block;
            object-fit: contain;
            background: #F5F4EF;
            border: 1px solid #1D1D1B;
        }

        .menu-table-wrap {
            width: 100%;
        }

        .menu-table {
            min-width: 980px;
            table-layout: fixed;
        }

        .menu-table .col-photo { width: 72px; }
        .menu-table .col-name { width: 230px; }
        .menu-table .col-category { width: 150px; }
        .menu-table .col-price { width: 130px; }
        .menu-table .col-variants { width: 80px; }
        .menu-table .col-status { width: 125px; }
        .menu-table .col-actions { width: 160px; }

        .menu-table td,
        .menu-table th {
            overflow-wrap: anywhere;
        }

        .menu-table td:last-child,
        .menu-table th:last-child {
            text-align: left;
        }

        .menu-table .actions {
            flex-wrap: nowrap;
            gap: 6px;
        }

        .menu-table .small-button {
            min-width: 64px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 10px;
        }

        .menu-table .actions form {
            margin: 0;
        }

        .menu-mobile-list { display: none; }

        .admin-menu-pagination {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            min-height: 38px;
        }

        .admin-menu-pagination__summary {
            color: #777777;
            font-size: 13px;
            white-space: nowrap;
        }

        .admin-menu-pagination__links {
            display: flex;
            align-items: center;
            gap: 4px;
            flex-wrap: wrap;
        }

        .admin-menu-pagination__link,
        .admin-menu-pagination__current,
        .admin-menu-pagination__disabled {
            min-width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #1D1D1B;
            background: #FFFFFF;
            color: #1D1D1B;
            text-decoration: none;
            font-size: 14px;
        }

        .admin-menu-pagination__link:hover,
        .admin-menu-pagination__link:focus-visible {
            background: #FFF8D8;
            outline: 2px solid #1D1D1B;
            outline-offset: 1px;
        }

        .admin-menu-pagination__current {
            background: #F4C542;
            color: #1D1D1B;
            font-weight: 700;
        }

        .admin-menu-pagination__disabled {
            color: #777777;
            background: #EFEFEF;
            cursor: not-allowed;
        }

        .admin-menu-pagination svg {
            width: 16px !important;
            height: 16px !important;
            max-width: 16px !important;
            max-height: 16px !important;
            flex: 0 0 16px;
            display: block;
        }

        .pagination {
            margin-top: 12px;
        }

        @media (max-width: 760px) {
            .menu-photo-modal {
                padding: 14px;
            }

            .menu-photo-modal__dialog {
                max-height: calc(100vh - 28px);
                padding: 10px;
            }

            .menu-photo-modal__image {
                max-height: calc(100vh - 110px);
            }

            .menu-desktop-table { display: none; }
            .menu-mobile-list {
                display: grid;
                gap: 10px;
            }
            .menu-mobile-card {
                border: 1px solid #1D1D1B;
                background: #FFFFFF;
                padding: 12px;
            }
            .menu-mobile-card__top {
                display: grid;
                grid-template-columns: 52px minmax(0, 1fr);
                gap: 10px;
                align-items: center;
            }
            .menu-mobile-photo {
                width: 56px;
                height: 56px;
                border: 1px solid #1D1D1B;
                object-fit: cover;
                object-position: center;
            }

            .menu-mobile-photo-button {
                width: 56px;
                height: 56px;
            }
            .menu-mobile-photo--empty {
                display: grid;
                place-items: center;
                background: #E8E8E8;
                font-size: 9px;
                text-align: center;
            }
            .menu-mobile-heading h3 {
                margin: 0 0 2px;
                font-size: 17px;
                line-height: 1.15;
                overflow-wrap: anywhere;
            }
            .menu-mobile-category,
            .menu-mobile-description {
                color: #777777;
            }
            .menu-mobile-description {
                margin: 9px 0;
                font-size: 13px;
                line-height: 1.35;
            }
            .menu-mobile-meta {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
                margin: 14px 0 10px;
            }
            .menu-mobile-meta div { min-width: 0; }
            .menu-mobile-meta dt {
                color: #777777;
                font-size: 12px;
            }
            .menu-mobile-meta dd {
                margin: 2px 0 0;
                font-size: 13px;
                overflow-wrap: anywhere;
            }
            .menu-mobile-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
            .menu-mobile-actions form { margin: 0; }
            .menu-mobile-actions .small-button {
                width: 100%;
                min-width: 0;
                height: 38px;
            }
            .menu-table {
                min-width: 980px;
            }

            .menu-table-wrap {
                max-width: calc(100vw - 28px);
            }

            .admin-menu-pagination {
                align-items: flex-start;
                flex-direction: column;
            }

            .admin-menu-pagination__links {
                width: 100%;
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 2px;
            }

            .admin-menu-pagination__summary {
                white-space: normal;
            }
        }
    </style>

    <script>
        const menuPhotoModal = document.getElementById('menu-photo-modal');
        const menuPhotoModalImage = menuPhotoModal.querySelector('.menu-photo-modal__image');
        const menuPhotoModalTitle = document.getElementById('menu-photo-modal-title');

        function closeMenuPhotoModal() {
            menuPhotoModal.classList.remove('is-open');
            menuPhotoModal.hidden = true;
            menuPhotoModalImage.removeAttribute('src');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('[data-photo-preview]').forEach(button => {
            button.addEventListener('click', () => {
                menuPhotoModalTitle.textContent = button.dataset.photoName || 'Pratinjau Foto';
                menuPhotoModalImage.src = button.dataset.photoPreview;
                menuPhotoModalImage.alt = button.dataset.photoName || 'Foto menu';
                menuPhotoModal.hidden = false;
                menuPhotoModal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
                menuPhotoModal.querySelector('.menu-photo-modal__close').focus();
            });
        });

        menuPhotoModal.querySelector('.menu-photo-modal__close').addEventListener('click', closeMenuPhotoModal);
        menuPhotoModal.addEventListener('click', event => {
            if (event.target === menuPhotoModal) closeMenuPhotoModal();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && menuPhotoModal.classList.contains('is-open')) {
                closeMenuPhotoModal();
            }
        });
    </script>
@endsection