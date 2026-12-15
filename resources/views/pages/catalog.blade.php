<x-layouts.app :title="$activeCategory?->name ?? 'Katalog Produk'">
    <div class="page">
        <x-ui.breadcrumb :items="[
            'Beranda' => route('home'),
            'Produk' => $activeCategory ? route('products.index') : null,
            ...($activeCategory ? [$activeCategory->name => null] : []),
        ]" />

        <div class="page-head">
            <h1>{{ $activeCategory?->name ?? ($filters['q'] ? 'Hasil pencarian “'.$filters['q'].'”' : 'Katalog Produk') }}</h1>
            <p>{{ $activeCategory?->note ?? 'Semua kebutuhan bahan bangunan dan perlengkapan rumah dalam satu tempat.' }}</p>
        </div>

        <div class="catalog-layout">
            <aside class="panel filter-panel">
                <h3>Kategori</h3>
                <ul class="filter-list">
                    <li>
                        <a href="{{ route('products.index', array_filter(['q' => $filters['q'], 'urut' => $filters['urut']])) }}"
                           class="{{ ! $activeCategory ? 'on' : '' }}">
                            Semua Produk <span class="count-badge">{{ $categories->sum('products_count') }}</span>
                        </a>
                    </li>
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('products.index', array_filter(['kategori' => $category->slug, 'q' => $filters['q'], 'urut' => $filters['urut']])) }}"
                               class="{{ $activeCategory?->id === $category->id ? 'on' : '' }}">
                                {{ $category->name }} <span class="count-badge">{{ $category->products_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <form method="GET" action="{{ route('products.index') }}">
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                    <input type="hidden" name="urut" value="{{ $filters['urut'] }}">
                    <label class="check-row">
                        <input type="checkbox" name="promo" value="1" @checked($filters['promo']) onchange="this.form.submit()">
                        Promo saja
                    </label>
                </form>
            </aside>

            <div>
                <form class="catalog-toolbar" method="GET" action="{{ route('products.index') }}">
                    <input type="hidden" name="q" value="{{ $filters['q'] }}">
                    <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}">
                    @if ($filters['promo'])
                        <input type="hidden" name="promo" value="1">
                    @endif
                    <p class="result-info">
                        Menampilkan <b>{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</b>
                        dari <b>{{ $products->total() }}</b> produk
                    </p>
                    <label class="sort">
                        Urutkan
                        <select name="urut" onchange="this.form.submit()">
                            <option value="terlaris" @selected($filters['urut'] === 'terlaris')>Paling laris</option>
                            <option value="harga-terendah" @selected($filters['urut'] === 'harga-terendah')>Harga terendah</option>
                            <option value="harga-tertinggi" @selected($filters['urut'] === 'harga-tertinggi')>Harga tertinggi</option>
                            <option value="rating" @selected($filters['urut'] === 'rating')>Rating tertinggi</option>
                            <option value="diskon" @selected($filters['urut'] === 'diskon')>Diskon terbesar</option>
                        </select>
                    </label>
                </form>

                @if ($products->isEmpty())
                    <div class="mt-18">
                        <x-ui.empty-state icon="🛒" title="Produk tidak ditemukan"
                                          message="Coba kata kunci atau kategori lain.">
                            <a class="btn solid" href="{{ route('products.index') }}">Lihat Semua Produk</a>
                        </x-ui.empty-state>
                    </div>
                @else
                    <div class="grid">
                        @foreach ($products as $product)
                            <x-store.product-card :product="$product" />
                        @endforeach
                    </div>
                    <x-ui.pagination :paginator="$products" />
                @endif
            </div>
        </div>
    </div>
</x-layouts.app>
