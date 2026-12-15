@props(['title', 'linkHref' => null, 'linkText' => 'Lihat Semua ›'])
<div class="sec-head">
    <h2 class="sec">{{ $title }}</h2>
    @if ($linkHref)
        <a href="{{ $linkHref }}">{{ $linkText }}</a>
    @endif
</div>
