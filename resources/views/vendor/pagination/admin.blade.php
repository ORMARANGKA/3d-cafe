@if ($paginator->hasPages())
    @php
        $elements = $elements ?? [];
    @endphp

    <nav class="admin-menu-pagination" role="navigation" aria-label="Navigasi halaman">
        <div class="admin-menu-pagination__summary">
            Menampilkan
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
            dari {{ $paginator->total() }} menu
        </div>

        <div class="admin-menu-pagination__links">
            @if ($paginator->onFirstPage())
                <span class="admin-menu-pagination__disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M12.7 5.3a1 1 0 010 1.4L9.4 10l3.3 3.3a1 1 0 01-1.4 1.4l-4-4a1 1 0 010-1.4l4-4a1 1 0 011.4 0z"/>
                    </svg>
                </span>
            @else
                <a class="admin-menu-pagination__link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M12.7 5.3a1 1 0 010 1.4L9.4 10l3.3 3.3a1 1 0 01-1.4 1.4l-4-4a1 1 0 010-1.4l4-4a1 1 0 011.4 0z"/>
                    </svg>
                </a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="admin-menu-pagination__disabled" aria-disabled="true">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="admin-menu-pagination__current" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="admin-menu-pagination__link" href="{{ $url }}" aria-label="Ke halaman {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="admin-menu-pagination__link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M7.3 14.7a1 1 0 010-1.4l3.3-3.3-3.3-3.3a1 1 0 011.4-1.4l4 4a1 1 0 010 1.4l-4 4a1 1 0 01-1.4 0z"/>
                    </svg>
                </a>
            @else
                <span class="admin-menu-pagination__disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                    <svg aria-hidden="true" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M7.3 14.7a1 1 0 010-1.4l3.3-3.3-3.3-3.3a1 1 0 011.4-1.4l4 4a1 1 0 010 1.4l-4 4a1 1 0 01-1.4 0z"/>
                    </svg>
                </span>
            @endif
        </div>
    </nav>
@endif
