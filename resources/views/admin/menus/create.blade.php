@extends('layouts.admin')

@section('title', 'Tambah Menu')

@section('content')
    <div class="topbar">
        <div>
            <h1>Tambah Menu</h1>
            <div class="subtitle">Masukkan informasi menu baru.</div>
        </div>
        <a href="{{ route('admin.menus.index') }}" class="button button-secondary">
            Kembali
        </a>
    </div>

    <section class="card">
        <form action="{{ route('admin.menus.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf

            @include('admin.menus._form')

            <div class="form-actions">
                <button type="submit" class="button">Simpan Menu</button>
                <a href="{{ route('admin.menus.index') }}"
                   class="button button-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection