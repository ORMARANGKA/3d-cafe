@extends('layouts.admin')

@section('title', 'Edit Menu')

@section('content')
    <div class="topbar">
        <div>
            <h1>Edit Menu</h1>
            <div class="subtitle">Perbarui informasi {{ $menu->name }}.</div>
        </div>
        <a href="{{ route('admin.menus.index') }}" class="button button-secondary">
            Kembali
        </a>
    </div>

    <section class="card">
        <form action="{{ route('admin.menus.update', $menu) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('admin.menus._form')

            <div class="form-actions">
                <button type="submit" class="button">Simpan Perubahan</button>
                <a href="{{ route('admin.menus.index') }}"
                   class="button button-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection