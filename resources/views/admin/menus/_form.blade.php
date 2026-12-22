<div class="form-grid">
    <div class="field">
        <label for="category_id">Kategori Menu *</label>
        <select name="category_id" id="category_id" required>
            <option value="">Pilih kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) old('category_id', $menu->category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="name">Nama Menu *</label>
        <input type="text" id="name" name="name"
               value="{{ old('name', $menu->name ?? '') }}"
               maxlength="255" required>
        @error('name')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="field full-width">
        <label for="description">Deskripsi</label>
        <textarea id="description" name="description"
                  placeholder="Deskripsi menu (opsional)">{{ old('description', $menu->description ?? '') }}</textarea>
        @error('description')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="price">Harga Dasar (Rp)</label>
        <input type="number" id="price" name="price"
               value="{{ old('price', $menu->price ?? '') }}"
               min="0" step="0.01"
               placeholder="Kosongkan jika harga melalui varian">
        @error('price')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="field">
        <label for="photo">Foto Menu persegi 1:1 (1200–5000 px, maksimal 8 MB)</label>
        <input type="file" id="photo" name="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        @error('photo')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    @if (isset($menu) && $menu->photo)
        <div class="field full-width">
            <label>Foto Saat Ini</label>
            <button type="button"
                    class="form-photo-preview"
                    id="form-photo-preview"
                    data-form-photo-preview="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                    data-form-photo-name="{{ $menu->name }}">
                <img class="current-photo"
                     src="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                     alt="{{ $menu->name }}">
            </button>
            <div class="subtitle">Unggah foto baru untuk mengganti foto saat ini.</div>
        </div>
    @else
        <div class="field full-width">
            <label>Pratinjau Foto</label>
            <button type="button" class="form-photo-preview form-photo-preview--empty" id="form-photo-preview">
                <span>Belum ada foto</span>
            </button>
        </div>
    @endif

    <div class="field full-width">
        <div class="checkbox-row">
            <input type="hidden" name="is_available" value="0">
            <input type="checkbox" id="is_available" name="is_available" value="1"
                @checked((bool) old('is_available', $menu->is_available ?? true))>
            <label for="is_available">Menu tersedia untuk dipesan</label>
        </div>
    </div>
</div>

<div class="form-photo-modal" id="form-photo-modal" role="dialog" aria-modal="true" aria-labelledby="form-photo-modal-title" hidden>
    <div class="form-photo-modal__dialog">
        <div class="form-photo-modal__header">
            <h2 id="form-photo-modal-title">Pratinjau Foto</h2>
            <button type="button" class="form-photo-modal__close" aria-label="Tutup pratinjau foto">&times;</button>
        </div>
        <img class="form-photo-modal__image" src="" alt="">
    </div>
</div>

<style>
    .form-photo-preview {
        width: 180px;
        height: 180px;
        border: 1px solid #1D1D1B;
        background: #F5F4EF;
        padding: 0;
        cursor: zoom-in;
    }

    .form-photo-preview .current-photo {
        width: 180px;
        height: 180px;
        border: 0;
        margin: 0;
        object-fit: cover;
        object-position: center;
    }

    .form-photo-preview--empty {
        display: grid;
        place-items: center;
        color: #777777;
        cursor: default;
    }

    .form-photo-modal {
        position: fixed;
        inset: 0;
        z-index: 100;
        align-items: center;
        justify-content: center;
        padding: 24px;
        background: rgba(29, 29, 27, .72);
    }

    .form-photo-modal.is-open { display: flex; }

    .form-photo-modal__dialog {
        width: min(560px, 100%);
        max-height: calc(100vh - 48px);
        overflow: auto;
        background: #FFFFFF;
        border: 2px solid #1D1D1B;
        padding: 14px;
    }

    .form-photo-modal__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 12px;
    }

    .form-photo-modal__header h2 { margin: 0; font-size: 20px; }

    .form-photo-modal__close {
        width: 38px;
        height: 38px;
        border: 1px solid #1D1D1B;
        background: #FFFFFF;
        font: inherit;
        font-size: 24px;
        cursor: pointer;
    }

    .form-photo-modal__image {
        width: 100%;
        max-height: min(70vh, 520px);
        display: block;
        object-fit: contain;
        background: #F5F4EF;
        border: 1px solid #1D1D1B;
    }

    @media (max-width: 760px) {
        .form-photo-preview,
        .form-photo-preview .current-photo {
            width: 180px;
            height: 180px;
            max-width: 100%;
        }
        .form-photo-modal { padding: 14px; }
        .form-photo-modal__dialog { max-height: calc(100vh - 28px); padding: 10px; }
        .form-photo-modal__image { max-height: calc(100vh - 110px); }
    }
</style>

<script>
    const formPhotoInput = document.getElementById('photo');
    const formPhotoModal = document.getElementById('form-photo-modal');
    const formPhotoModalImage = formPhotoModal.querySelector('.form-photo-modal__image');
    const formPhotoModalTitle = document.getElementById('form-photo-modal-title');

    function closeFormPhotoModal() {
        formPhotoModal.classList.remove('is-open');
        formPhotoModal.hidden = true;
        formPhotoModalImage.removeAttribute('src');
        document.body.style.overflow = '';
    }

    document.addEventListener('click', event => {
        const button = event.target.closest('[data-form-photo-preview]');
        if (!button) return;

        formPhotoModalTitle.textContent = button.dataset.formPhotoName || 'Pratinjau Foto';
        formPhotoModalImage.src = button.dataset.formPhotoPreview;
        formPhotoModalImage.alt = button.dataset.formPhotoName || 'Foto menu';
        formPhotoModal.hidden = false;
        formPhotoModal.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        formPhotoModal.querySelector('.form-photo-modal__close').focus();
    });

    formPhotoInput?.addEventListener('change', () => {
        const file = formPhotoInput.files?.[0];
        const previewButton = document.getElementById('form-photo-preview');
        if (!file || !previewButton) return;

        const reader = new FileReader();
        reader.addEventListener('load', () => {
            previewButton.classList.remove('form-photo-preview--empty');
            previewButton.innerHTML = '<img class="current-photo" alt="Pratinjau foto baru">';
            previewButton.querySelector('img').src = String(reader.result);
            previewButton.dataset.formPhotoPreview = String(reader.result);
            previewButton.dataset.formPhotoName = file.name;
            previewButton.style.cursor = 'zoom-in';
        });
        reader.readAsDataURL(file);
    });

    formPhotoModal.querySelector('.form-photo-modal__close').addEventListener('click', closeFormPhotoModal);
    formPhotoModal.addEventListener('click', event => {
        if (event.target === formPhotoModal) closeFormPhotoModal();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && formPhotoModal.classList.contains('is-open')) closeFormPhotoModal();
    });
</script>