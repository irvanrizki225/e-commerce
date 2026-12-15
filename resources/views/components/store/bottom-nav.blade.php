@props(['cartCount' => 0])
<nav class="bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><span class="ic">⌂</span>Beranda</a>
    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'on' : '' }}"><span class="ic">▦</span>Kategori</a>
    <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'on' : '' }}">
        <span class="ic">🛒</span>Keranjang
        @if ($cartCount > 0)
            <span class="badge">{{ $cartCount }}</span>
        @endif
    </a>
    <a href="{{ route('account') }}" class="{{ request()->routeIs('account') ? 'on' : '' }}"><span class="ic">🧾</span>Pesanan</a>
    <a href="{{ auth()->check() ? route('account') : route('login') }}"><span class="ic">👤</span>Akun</a>
</nav>
