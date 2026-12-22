@extends('layouts.admin')

@section('title', 'Pengaturan Kategori')

@section('content')
    <div class="topbar">
        <div>
            <h1>Pengaturan Kategori</h1>
            <div class="subtitle">Kelola kategori menu yang digunakan pada aplikasi.</div>
        </div>
    </div>

    <section class="card">
        <h2 style="margin-top:0;font-size:18px;">Tambah Kategori</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST" class="category-add-form">
            @csrf
            <div class="field" style="margin-bottom:0;">
                <label for="category-name">Nama Kategori</label>
                <input id="category-name" name="name" value="{{ old('name') }}" maxlength="255" required>
            </div>
            <div class="field" style="margin-bottom:0;">
                <button type="submit" class="button">Tambah</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="table-wrap category-table-wrap category-desktop-table">
            <table class="category-table">
                <colgroup>
                    <col class="category-col-number">
                    <col class="category-col-name">
                    <col class="category-col-count">
                    <col class="category-col-actions">
                </colgroup>
                <thead>
                    <tr>
                        <th style="width:70px;">Nomor</th>
                        <th>Nama Kategori</th>
                        <th style="width:140px;">Jumlah Menu</th>
                        <th style="width:240px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <form id="edit-category-{{ $category->id }}"
                                      action="{{ route('admin.categories.update', $category) }}"
                                      method="POST"
                                      class="category-edit-form"
                                      style="display:none;gap:8px;align-items:center;">
                                    @csrf
                                    @method('PUT')
                                    <input name="name" value="{{ $category->name }}" maxlength="255" required>
                                    <button type="submit" class="small-button">Simpan</button>
                                    <button type="button" class="small-button category-edit-cancel" data-category-id="{{ $category->id }}">Batal</button>
                                </form>
                                <span class="category-name" data-category-id="{{ $category->id }}">{{ $category->name }}</span>
                            </td>
                            <td>{{ $category->menus_count }}</td>
                            <td>
                                <div class="actions">
                                    <button type="button"
                                            class="small-button category-edit-button"
                                            data-category-id="{{ $category->id }}">Edit</button>
                                    @if ($category->menus_count === 0)
                                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                              onsubmit="return confirm('Hapus kategori {{ e($category->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="small-button danger">Hapus</button>
                                        </form>
                                    @else
                                        <button type="button"
                                                class="small-button danger category-delete-button"
                                                data-category-id="{{ $category->id }}"
                                                data-category-name="{{ $category->name }}">Hapus</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="category-mobile-list">
            @forelse ($categories as $index => $category)
                <article class="category-mobile-card">
                    <div class="category-mobile-card__top">
                        <span class="category-mobile-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="category-mobile-count">{{ $category->menus_count }} menu</span>
                    </div>
                    <h3 class="category-mobile-name">{{ $category->name }}</h3>

                    <form id="mobile-edit-category-{{ $category->id }}"
                          action="{{ route('admin.categories.update', $category) }}"
                          method="POST"
                          class="category-mobile-edit-form">
                        @csrf
                        @method('PUT')
                        <label for="mobile-category-name-{{ $category->id }}">Nama kategori</label>
                        <input id="mobile-category-name-{{ $category->id }}"
                               name="name"
                               value="{{ $category->name }}"
                               maxlength="255"
                               required>
                        <div class="category-mobile-edit-actions">
                            <button type="submit" class="small-button">Simpan</button>
                            <button type="button"
                                    class="small-button category-mobile-edit-cancel"
                                    data-category-id="{{ $category->id }}">Batal</button>
                        </div>
                    </form>

                    <div class="category-mobile-actions">
                        <button type="button"
                                class="small-button category-mobile-edit-button"
                                data-category-id="{{ $category->id }}">Edit</button>
                        @if ($category->menus_count === 0)
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                  onsubmit="return confirm('Hapus kategori {{ e($category->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="small-button danger">Hapus</button>
                            </form>
                        @else
                            <button type="button"
                                    class="small-button danger category-delete-button"
                                    data-category-id="{{ $category->id }}"
                                    data-category-name="{{ $category->name }}">Hapus</button>
                        @endif
                    </div>
                </article>
            @empty
                <p class="category-mobile-empty">Belum ada kategori.</p>
            @endforelse
        </div>
    </section>

    <div id="category-delete-modal"
         class="category-modal"
         role="dialog"
         aria-modal="true"
         aria-labelledby="category-delete-title"
         style="display:none;">
        <div class="category-modal-dialog">
            <h2 id="category-delete-title" style="margin-top:0;">Pindahkan Menu dan Hapus Kategori</h2>
            <p>Kategori <strong id="category-delete-name"></strong> masih memiliki menu. Pilih kategori tujuan untuk memindahkan seluruh menu sebelum kategori asal dihapus.</p>
            <form id="category-delete-form" method="POST">
                @csrf
                @method('DELETE')
                <div class="field">
                    <label for="target-category-id">Kategori Tujuan</label>
                    <select id="target-category-id" name="target_category_id" required>
                        <option value="">Pilih kategori tujuan</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" data-category-id="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-actions">
                    <button type="submit" class="button">Pindahkan dan Hapus</button>
                    <button type="button" id="category-delete-cancel" class="button button-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .category-add-form {
            display: grid;
            grid-template-columns: minmax(220px, 1fr) auto;
            gap: 10px;
            align-items: end;
        }

        .category-add-form .field { margin-bottom: 0; }
        .category-add-form .button { height: 40px; }

        .category-edit-form { display: flex; }
        .category-mobile-list { display: none; }
        .category-table-wrap { max-width: 100%; }
        .category-table { min-width: 650px; table-layout: fixed; }
        .category-col-number { width: 70px; }
        .category-col-name { width: auto; }
        .category-col-count { width: 120px; }
        .category-col-actions { width: 150px; }
        .category-table .actions { flex-wrap: nowrap; }
        .category-table .small-button {
            min-width: 64px;
            height: 38px;
        }
        .category-edit-form input { min-width: 180px; }
        .category-modal {
            position: fixed;
            inset: 0;
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(23,23,23,.55);
        }
        .category-modal.is-open { display:flex !important; }
        .category-modal-dialog {
            width:min(520px,100%);
            max-height:85vh;
            overflow:auto;
            background:white;
            border:1px solid #1D1D1B;
            padding:20px;
            box-shadow:4px 4px 0 rgba(29,29,27,.18);
        }

        @media (max-width: 760px) {
            .category-desktop-table { display: none; }
            .category-mobile-list {
                display: grid;
                gap: 10px;
            }
            .category-mobile-card {
                border: 1px solid #1D1D1B;
                background: #FFFFFF;
                padding: 12px;
            }
            .category-mobile-card__top {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 8px;
                color: #777777;
                font-size: 13px;
            }
            .category-mobile-number {
                color: #1D1D1B;
                font-weight: 700;
            }
            .category-mobile-name {
                margin: 5px 0 10px;
                font-size: 18px;
                line-height: 1.2;
                overflow-wrap: anywhere;
            }
            .category-mobile-actions,
            .category-mobile-edit-actions {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
            .category-mobile-actions form { margin: 0; }
            .category-mobile-actions .small-button,
            .category-mobile-actions form .small-button,
            .category-mobile-edit-actions .small-button {
                width: 100%;
                min-width: 0;
                height: 38px;
            }
            .category-mobile-edit-form {
                display: none;
                margin-bottom: 10px;
            }
            .category-mobile-edit-form.is-open { display: grid; gap: 8px; }
            .category-mobile-edit-form label {
                font-size: 14px;
                font-weight: 700;
            }
            .category-mobile-empty { margin: 0; }
            .category-add-form { grid-template-columns: 1fr; }
            .category-add-form .button { width: 100%; }
            .category-modal { align-items: flex-end; }
            .category-modal-dialog {
                width: 100%;
                max-height: calc(100vh - 32px);
                padding: 16px;
            }
            .category-modal-dialog .form-actions {
                display: grid;
                grid-template-columns: 1fr;
            }
        }
    </style>

    <script>
        document.querySelectorAll('.category-edit-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var id = button.dataset.categoryId;
                document.querySelector('.category-name[data-category-id="' + id + '"]').style.display = 'none';
                document.getElementById('edit-category-' + id).style.display = 'flex';
                document.querySelector('#edit-category-' + id + ' input').focus();
            });
        });

        document.querySelectorAll('.category-edit-cancel').forEach(function (button) {
            button.addEventListener('click', function () {
                var id = button.dataset.categoryId;
                document.getElementById('edit-category-' + id).style.display = 'none';
                document.querySelector('.category-name[data-category-id="' + id + '"]').style.display = '';
            });
        });

        document.querySelectorAll('.category-mobile-edit-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var id = button.dataset.categoryId;
                var form = document.getElementById('mobile-edit-category-' + id);
                form.classList.add('is-open');
                form.querySelector('input').focus();
            });
        });

        document.querySelectorAll('.category-mobile-edit-cancel').forEach(function (button) {
            button.addEventListener('click', function () {
                var id = button.dataset.categoryId;
                document.getElementById('mobile-edit-category-' + id).classList.remove('is-open');
            });
        });

        var deleteModal = document.getElementById('category-delete-modal');
        var deleteForm = document.getElementById('category-delete-form');
        var targetSelect = document.getElementById('target-category-id');

        document.querySelectorAll('.category-delete-button').forEach(function (button) {
            button.addEventListener('click', function () {
                var sourceId = button.dataset.categoryId;
                document.getElementById('category-delete-name').textContent = button.dataset.categoryName;
                deleteForm.action = @json(url('/admin/categories')) + '/' + sourceId;

                Array.from(targetSelect.options).forEach(function (option) {
                    if (!option.value) return;
                    option.hidden = option.value === sourceId;
                    option.disabled = option.value === sourceId;
                });
                targetSelect.value = '';
                deleteModal.classList.add('is-open');
                targetSelect.focus();
            });
        });

        function closeDeleteModal() {
            deleteModal.classList.remove('is-open');
        }

        document.getElementById('category-delete-cancel').addEventListener('click', closeDeleteModal);
        deleteModal.addEventListener('click', function (event) {
            if (event.target === deleteModal) closeDeleteModal();
        });
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && deleteModal.classList.contains('is-open')) closeDeleteModal();
        });
    </script>
@endsection
