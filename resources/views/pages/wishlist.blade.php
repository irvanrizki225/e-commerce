<x-layouts.app title="Wishlist">
    <div class="page">
        <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Wishlist' => null]" />
        <div class="page-head">
            <h1>Wishlist Saya</h1>
            <p>Produk yang Anda simpan untuk dibeli nanti.</p>
        </div>

        @if ($products->isEmpty())
            <x-ui.empty-state icon="♡" title="Wishlist masih kosong"
                              message="Tekan ikon hati pada produk untuk menyimpannya di sini.">
                <a class="btn solid" href="{{ route('products.index') }}">Jelajahi Produk</a>
            </x-ui.empty-state>
        @else
            <div class="grid">
                @foreach ($products as $product)
                    <x-store.product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
