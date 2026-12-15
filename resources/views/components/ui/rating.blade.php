@props(['rating' => 0, 'sold' => null])
<span class="meta">
    <span class="star">★ {{ number_format($rating, 1, ',', '.') }}</span>
    @if ($sold !== null)
        · Terjual {{ number_format($sold, 0, ',', '.') }}
    @endif
</span>
