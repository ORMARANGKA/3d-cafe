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
        <div class="table-wrap">
            <table>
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
                                    <img class="menu-photo"
                                         src="{{ asset('storage/' . $menu->photo) }}"
                                         alt="{{ $menu->name }}">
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

        <div class="pagination">
            {{ $menus->links() }}
        </div>
    </section>
@endsection