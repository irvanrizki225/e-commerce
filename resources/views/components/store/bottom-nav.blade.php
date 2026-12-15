@props(['cartCount' => 0])
<nav class="bottom-nav" aria-label="Navigasi bawah">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}"><x-ui.icon name="home" />Beranda</a>
    <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'on' : '' }}"><x-ui.icon name="grid" />Kategori</a>
    <a href="{{ route('cart.index') }}" class="{{ request()->routeIs('cart.*') ? 'on' : '' }}">
        <x-ui.icon name="cart" />Keranjang
        @if ($cartCount > 0)
            <span class="badge">{{ $cartCount }}</span>
        @endif
    </a>
    <a href="{{ route('account') }}" class="{{ request()->routeIs('account') ? 'on' : '' }}"><x-ui.icon name="receipt" />Pesanan</a>
    <a href="{{ auth()->check() ? route('account') : route('login') }}"><x-ui.icon name="user" />Akun</a>
</nav>
