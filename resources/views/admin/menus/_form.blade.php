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
        <label for="photo">Foto Menu (maksimal 2 MB)</label>
        <input type="file" id="photo" name="photo" accept="image/*">
        @error('photo')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    @if (isset($menu) && $menu->photo)
        <div class="field full-width">
            <label>Foto Saat Ini</label>
            <img class="current-photo"
                 src="{{ asset('storage/' . $menu->photo) }}"
                 alt="{{ $menu->name }}">
            <div class="subtitle">Unggah foto baru untuk mengganti foto saat ini.</div>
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