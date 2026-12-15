<div class="topbar">
    <div class="wrap">
        <span class="promo"><x-ui.icon name="ticket" size="15" /> Gratis Ongkir + Banyak Promo <span class="hide-m">belanja di aplikasi ›</span></span>
        <a class="hide-m" href="tel:+6281200000000"><x-ui.icon name="phone" size="15" /> Hotline {{ config('store.hotline') }}</a>
        <span class="spacer"></span>
        <a href="{{ route('account') }}">📍 Lacak Pesanan</a>
        @guest
            <a href="{{ route('register') }}">🎁 Registrasi Member</a>
        @endguest
        <a href="#" aria-label="Bahasa Indonesia">ID</a>
    </div>
</div>
