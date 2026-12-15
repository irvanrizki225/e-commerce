<x-layouts.app>
    <x-store.hero-carousel />
    <x-store.quick-strip />

    <section id="kategori">
        <x-ui.section-heading title="Belanja per Kategori" :link-href="route('products.index')" />
        <div class="cat-grid">
            @foreach ($categories as $category)
                <x-store.category-card :category="$category" />
            @endforeach
        </div>
    </section>

    <x-store.flash-sale :products="$flashSaleProducts" />

    <section id="produk">
        <div class="sec-head">
            <h2 class="sec">Paling Diminati <span class="text-navy">#{{ config('store.name') }}Aja</span></h2>
            <a href="{{ route('products.index') }}">Lihat Semua ›</a>
        </div>
        <div class="grid">
            @foreach ($popularProducts as $product)
                <x-store.product-card :product="$product" />
            @endforeach
        </div>
    </section>

    <x-store.promo-banners />
    <x-store.brand-strip />
    <x-store.services />
    <x-store.tips />
    <x-store.newsletter />
</x-layouts.app>
