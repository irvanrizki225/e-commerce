@props(['cartCount' => 0, 'wishlistCount' => 0, 'currentStore' => null])
<header class="main">
    <div class="wrap">
        <div class="header-row">
            <a class="logo" href="{{ route('home') }}">
                {{ Str::before(config('store.name'), 'Ku') }}<span>{{ Str::after(config('store.name'), 'Bangun') ?: '' }}</span>
                <small>{{ config('store.tagline') }}</small>
            </a>

            <details class="store-menu">
                <summary class="store-btn" aria-label="Pilih toko">
                    <span class="pin"><x-ui.icon name="pin" size="20" /></span>
                    <span><small>Anda Belanja Di</small><b>{{ $currentStore }}</b></span>
                    <span aria-hidden="true">▾</span>
                </summary>
                <div class="store-dropdown">
                    @foreach (config('store.stores') as $store)
                        <form method="POST" action="{{ route('store.select') }}">
                            @csrf
                            <input type="hidden" name="store" value="{{ $store }}">
                            <button type="submit" class="{{ $store === $currentStore ? 'on' : '' }}">
                                <x-ui.icon name="pin" size="16" /> {{ $store }}
                            </button>
                        </form>
                    @endforeach
                </div>
            </details>

            <form class="search" method="GET" action="{{ route('products.index') }}" role="search">
                <x-ui.icon name="search" size="19" />
                <input type="search" name="q" value="{{ request('q') }}"
                       placeholder="Cari semen, cat, keramik…" aria-label="Cari produk" autocomplete="off">
                <button class="go" type="submit">Cari</button>
            </form>

            <a class="icon-btn" href="{{ route('wishlist.index') }}" aria-label="Wishlist">
                <x-ui.icon name="heart" />
                @if ($wishlistCount > 0)
                    <span class="badge">{{ $wishlistCount }}</span>
                @endif
            </a>
            <a class="icon-btn" href="{{ route('cart.index') }}" aria-label="Keranjang belanja">
                <x-ui.icon name="cart" />
                @if ($cartCount > 0)
                    <span class="badge">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <a class="user-chip" href="{{ route('account') }}">
                    <span class="avatar">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="hide-m">{{ Str::before(auth()->user()->name, ' ') }}</span>
                </a>
            @else
                <a class="btn ghost" href="{{ route('login') }}">Masuk</a>
                <a class="btn solid" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>

    <nav class="menu" aria-label="Menu utama">
        <div class="wrap">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('products.index') }}" class="{{ request()->routeIs('products.*') ? 'active' : '' }}">Kategori</a>
            <a href="{{ route('products.index', ['promo' => 1]) }}">Promo Spesial</a>
            <a href="{{ route('home') }}#brand">Shop by Brand</a>
            <a href="{{ route('home') }}#tips">Tips &amp; Trik</a>
            <a href="{{ route('home') }}#layanan">Layanan Kami</a>
            <a href="{{ route('wishlist.index') }}">Wishlist</a>
            <a href="{{ route('account') }}">Akun Saya</a>
        </div>
    </nav>
</header>
