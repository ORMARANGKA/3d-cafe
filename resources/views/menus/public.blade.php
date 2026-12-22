<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu 3D Cafe</title>
    <style>
        * { box-sizing: border-box; border-radius: 0 !important; font-family: "Times New Roman", Times, serif; }
        body { margin: 0; background: #F5F4EF; color: #1D1D1B; }
        main { width: min(1100px, calc(100% - 32px)); margin: 32px auto; }
        h1 { margin: 0 0 4px; font-size: 30px; }
        .subtitle { color: #777777; margin-bottom: 24px; }
        .public-menu-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .public-menu-category { border: 1px solid #1D1D1B; background: #FFFFFF; padding: 12px; }
        .public-menu-category h2 { margin: 0 0 10px; font-size: 18px; }
        .public-menu-item { display: grid; grid-template-columns: 96px minmax(0, 1fr); gap: 12px; padding: 8px 0; border-top: 1px solid #D5D5D5; }
        .public-menu-photo, .public-menu-placeholder { width: 96px; height: 96px; border: 1px solid #1D1D1B; background: #EEEEEE; }
        .public-menu-photo { object-fit: cover; object-position: center; }
        .public-menu-placeholder { display: grid; place-items: center; color: #777777; font-size: 12px; text-align: center; }
        .public-menu-name { margin: 0 0 4px; font-size: 16px; }
        .public-menu-category-name { color: #777777; font-size: 13px; }
        .public-menu-description { margin: 6px 0; color: #777777; font-size: 13px; }
        .public-menu-price { margin-top: 6px; font-size: 14px; }
        .public-menu-variants { margin: 8px 0 0; padding: 0; list-style: none; }
        .public-menu-variants li { display: flex; justify-content: space-between; gap: 8px; border-top: 1px solid #E5E5E5; padding-top: 4px; font-size: 13px; }
        .public-menu-status { color: #1D1D1B; font-weight: 700; }
        .public-menu-empty { color: #777777; }
        @media (max-width: 900px) { .public-menu-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 600px) {
            main { width: calc(100% - 24px); margin: 20px auto; }
            .public-menu-grid { grid-template-columns: 1fr; }
            .public-menu-item { grid-template-columns: 84px minmax(0, 1fr); }
            .public-menu-photo, .public-menu-placeholder { width: 84px; height: 84px; }
            .public-menu-variants li { align-items: flex-start; flex-direction: column; gap: 2px; }
        }
    </style>
</head>
<body>
<main>
    <h1>Menu 3D Cafe</h1>
    <div class="subtitle">Daftar menu yang tersedia.</div>
    <div class="public-menu-grid">
        @forelse ($categories as $category)
            <section class="public-menu-category">
                <h2>{{ $category->name }}</h2>
                @forelse ($category->menus as $menu)
                    <article class="public-menu-item">
                        @if (\App\Support\MenuPhoto::optimizedUrl($menu->photo))
                            <img class="public-menu-photo"
                                 src="{{ \App\Support\MenuPhoto::optimizedUrl($menu->photo) }}"
                                 alt="{{ $menu->name }}"
                                 loading="lazy"
                                 width="96"
                                 height="96">
                        @else
                            <div class="public-menu-placeholder">Tanpa foto</div>
                        @endif
                        <div>
                            <h3 class="public-menu-name">{{ $menu->name }}</h3>
                            <div class="public-menu-category-name">{{ $menu->category?->name }}</div>
                            @if ($menu->description)
                                <p class="public-menu-description">{{ $menu->description }}</p>
                            @endif
                            @if ($menu->price !== null)
                                <div class="public-menu-price">
                                    Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                                </div>
                            @endif
                            @if ($menu->variants->isNotEmpty())
                                <ul class="public-menu-variants">
                                    @foreach ($menu->variants as $variant)
                                        <li>
                                            <span>{{ $variant->name }}{{ $variant->is_available ? '' : ' (Tidak tersedia)' }}</span>
                                            @if ($variant->price !== null)
                                                <span>Rp{{ number_format((float) $variant->price, 0, ',', '.') }}</span>
                                            @else
                                                <span>Harga belum tersedia</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                            <div class="public-menu-status">Tersedia</div>
                        </div>
                    </article>
                @empty
                    <div class="public-menu-empty">Belum ada menu tersedia.</div>
                @endforelse
            </section>
        @empty
            <p>Belum ada kategori.</p>
        @endforelse
    </div>
</main>
</body>
</html>
