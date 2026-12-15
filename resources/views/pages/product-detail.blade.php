<x-layouts.app :title="$product->name" :description="$product->description">
    @inject('wishlist', 'App\Services\WishlistService')
    <div class="page">
        <x-ui.breadcrumb :items="[
            'Beranda' => route('home'),
            'Produk' => route('products.index'),
            $product->category->name => route('products.index', ['kategori' => $product->category->slug]),
            $product->name => null,
        ]" />

        <div class="detail-layout">
            <div class="detail-gallery">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                @if ($product->discount_percent > 0)
                    <span class="disc">-{{ $product->discount_percent }}%</span>
                @endif
            </div>

            <div class="detail-info">
                <span class="detail-cat">
                    {{ $product->category->name }} · SKU {{ $product->sku }}
                </span>
                <h1>{{ $product->name }}</h1>

                <div class="detail-meta">
                    <span><span class="star">★ {{ number_format($product->rating, 1, ',', '.') }}</span> rating</span>
                    <span>Terjual {{ number_format($product->sold, 0, ',', '.') }}</span>
                    <span class="{{ $product->in_stock ? 'stock-ok' : 'stock-out' }}">{{ $product->in_stock ? 'Stok '.$product->stock.' tersedia' : 'Stok habis' }}</span>
                </div>

                <div class="detail-price">
                    <span class="price">{{ $product->formatted_price }}</span>
                    @if ($product->discount_percent > 0)
                        <span class="old">{{ $product->formatted_old_price }}</span>
                        <span class="hemat">Hemat {{ \App\Support\Money::format($product->savings) }}</span>
                    @endif
                    <p class="muted-note" style="margin:10px 0 0;font-size:13.5px">
                        Gratis ongkir untuk belanja di atas {{ \App\Support\Money::format(config('store.free_shipping_threshold')) }} ·
                        Cicilan 0% hingga 12 bulan
                    </p>
                </div>

                <p class="detail-desc">{{ $product->description }}</p>

                <form method="POST" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <div class="buy-box">
                        <x-ui.qty-picker :max="max(1, $product->stock)" />
                        <button class="btn ghost" type="submit" @disabled(! $product->in_stock)>+ Keranjang</button>
                        <button class="btn danger" type="submit" name="buy_now" value="1" @disabled(! $product->in_stock)>
                            Beli Sekarang
                        </button>
                    </div>
                </form>

                <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                    @csrf
                    <button class="btn ghost" type="submit">
                        {{ $wishlist->contains($product->id) ? '♥ Tersimpan di Wishlist' : '♡ Tambah ke Wishlist' }}
                    </button>
                </form>

                <div class="shipping-notes">
                    <div><b><x-ui.icon name="truck" size="17" /> Pengiriman</b>Armada toko untuk material berat, same day di area tertentu.</div>
                    <div><b><x-ui.icon name="wrench" size="17" /> Instalasi</b>Teknisi bersertifikat dengan garansi pemasangan.</div>
                    <div><b><x-ui.icon name="shield" size="17" /> Garansi &amp; Retur</b>Garansi resmi brand, retur 14 hari untuk cacat produksi.</div>
                </div>
            </div>
        </div>

        <section>
            <x-ui.section-heading title="Spesifikasi Produk" />
            <div class="panel panel-table">
                <table class="spec-table">
                    @foreach (($product->specs ?? []) as $key => $value)
                        <tr><th>{{ $key }}</th><td>{{ $value }}</td></tr>
                    @endforeach
                    <tr><th>SKU</th><td>{{ $product->sku }}</td></tr>
                    <tr><th>Stok</th><td>{{ $product->stock }}</td></tr>
                </table>
            </div>
        </section>

        @if ($relatedProducts->isNotEmpty())
            <section>
                <x-ui.section-heading title="Produk Terkait"
                                      :link-href="route('products.index', ['kategori' => $product->category->slug])" />
                <div class="grid">
                    @foreach ($relatedProducts as $related)
                        <x-store.product-card :product="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.app>
