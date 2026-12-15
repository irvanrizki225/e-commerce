@props(['items' => []])
{{-- $items: ['Beranda' => url, 'Produk' => url, 'Nama Produk' => null] --}}
<nav class="breadcrumb" aria-label="Breadcrumb">
    @foreach ($items as $label => $url)
        @if (! $loop->first)
            <span class="sep">›</span>
        @endif
        @if ($url)
            <a href="{{ $url }}">{{ $label }}</a>
        @else
            <span aria-current="page">{{ $label }}</span>
        @endif
    @endforeach
</nav>
