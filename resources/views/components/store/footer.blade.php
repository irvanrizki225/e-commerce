@props(['categories' => collect()])
<footer id="footer">
    <div class="wrap">
        <div class="foot-grid">
            <div>
                <h4>Bantuan</h4>
                <ul>
                    <li><a href="{{ route('home') }}#layanan">Cara Berbelanja</a></li>
                    <li><a href="{{ route('home') }}#layanan">Tanya Jawab</a></li>
                    <li><a href="{{ route('account') }}">Lacak Pesanan</a></li>
                    <li><a href="mailto:{{ config('store.email') }}">Hubungi Kami</a></li>
                </ul>
            </div>
            <div>
                <h4>Belanja di {{ config('store.name') }}</h4>
                <ul>
                    <li><a href="{{ route('register') }}">Member {{ config('store.name') }}</a></li>
                    <li><a href="{{ route('products.index') }}">Katalog Produk</a></li>
                    <li><a href="{{ route('products.index', ['promo' => 1]) }}">Promo Spesial</a></li>
                    <li><a href="{{ route('cart.index') }}">Keranjang Saya</a></li>
                </ul>
            </div>
            <div>
                <h4>Kategori</h4>
                <ul>
                    @foreach ($categories->take(5) as $category)
                        <li><a href="{{ route('products.index', ['kategori' => $category->slug]) }}">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <h4>Tentang Kami</h4>
                <ul>
                    <li><a href="{{ route('home') }}#layanan">Tentang {{ config('store.name') }}</a></li>
                    <li><a href="{{ route('home') }}#tips">Blog &amp; Tips</a></li>
                    <li><a href="#" data-toast="Halaman Karir segera hadir.">Karir</a></li>
                    <li><a href="#" data-toast="Halaman Kebijakan Privasi segera hadir.">Kebijakan Privasi</a></li>
                </ul>
            </div>
            <div>
                <h4>Download Aplikasi {{ config('store.name') }}</h4>
                <div class="app-btn">
                    <button type="button" data-toast="Aplikasi Android segera hadir."><small>DAPATKAN DI</small><b>▶ Google Play</b></button>
                    <button type="button" data-toast="Aplikasi iOS segera hadir."><small>Download on the</small><b> App Store</b></button>
                </div>
                <p class="hotline mt-18" style="margin-bottom:0">{{ config('store.hotline') }}</p>
                <small class="muted-note">Hotline setiap hari 08.00–21.00 WIB</small>
            </div>
        </div>
        <div class="foot-bottom">
            <span>© {{ now()->year }} {{ config('store.name') }} — Template e-commerce Laravel. Ganti nama toko di <code>config/store.php</code>.</span>
            <span>Syarat &amp; Ketentuan · Kebijakan Privasi</span>
        </div>
    </div>
</footer>
