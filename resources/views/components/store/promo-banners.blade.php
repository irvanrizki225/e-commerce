@php
    $banners = [
        ['image' => 'images/banners/banner-1.jpg', 'alt' => 'Dapur modern berwarna putih',
         'title' => 'Dapur Impian, Cicilan 0%', 'text' => 'Kitchen sink, kompor tanam & kabinet dapur dengan cicilan hingga 12 bulan.',
         'url' => route('products.index', ['kategori' => 'dapur'])],
        ['image' => 'images/banners/banner-2.jpg', 'alt' => 'Deretan elektronik rumah tangga di toko',
         'title' => 'Elektronik #SemurahItu', 'text' => 'AC, water heater, dan kulkas hemat energi dengan gratis instalasi.',
         'url' => route('products.index', ['kategori' => 'elektronik'])],
        ['image' => 'images/banners/banner-3.jpg', 'alt' => 'Tumpukan sak semen',
         'title' => 'Material Proyek Harga Grosir', 'text' => 'Semen, cat, dan keramik harga spesial untuk kontraktor & developer.',
         'url' => route('products.index', ['kategori' => 'bahan-bangunan'])],
    ];
@endphp

<section id="promo">
    <x-ui.section-heading title="Penawaran Saat Ini" :link-href="route('products.index', ['promo' => 1])" />
    <div class="banners">
        @foreach ($banners as $banner)
            <a class="banner" href="{{ $banner['url'] }}">
                <img src="{{ asset($banner['image']) }}" alt="{{ $banner['alt'] }}" loading="lazy">
                <span class="t"><b>{{ $banner['title'] }}</b><small>{{ $banner['text'] }}</small></span>
            </a>
        @endforeach
    </div>
</section>
