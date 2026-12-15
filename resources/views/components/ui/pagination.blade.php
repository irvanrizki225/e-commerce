@props(['paginator'])
@if ($paginator->hasPages())
    <nav class="pagination" aria-label="Halaman produk">
        @if ($paginator->onFirstPage())
            <span class="disabled">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" aria-label="Halaman sebelumnya">‹</a>
        @endif

        @foreach ($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
            @if ($page === $paginator->currentPage())
                <span class="on" aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $url }}">{{ $page }}</a>
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" aria-label="Halaman berikutnya">›</a>
        @else
            <span class="disabled">›</span>
        @endif
    </nav>
@endif
