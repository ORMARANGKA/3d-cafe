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
        <form action="{{ route('admin.categories.store') }}" method="POST" class="filters" style="grid-template-columns:minmax(220px,1fr) auto;">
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
        <div class="table-wrap">
            <table>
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
        .category-edit-form { display: flex; }
        .category-modal {
            position: fixed;
            inset: 0;
            z-index: 60;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(23,23,23,.55);
        }
        .category-modal.is-open { display:flex !important; }
        .category-modal-dialog {
            width:min(520px,100%);
            max-height:85vh;
            overflow:auto;
            background:white;
            border:1px solid #d5d5d5;
            padding:22px;
            box-shadow:4px 4px 0 rgba(29,29,27,.18);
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
