@php
    $slides = [
        [
            'image' => 'images/hero/hero-1.jpg',
            'alt' => 'Interior ruang keluarga modern yang terang',
            'tag' => 'Renovasi & DIY',
            'title' => 'Rumah Makin Nyaman, Harga Makin Hemat',
            'text' => 'Diskon hingga 50% untuk cat, lantai, dan perlengkapan rumah. Gratis ongkir untuk belanja di atas Rp500 ribu.',
            'cta' => 'Belanja Sekarang',
            'url' => route('products.index'),
        ],
        [
            'image' => 'images/hero/hero-2.jpg',
            'alt' => 'Kamar mandi modern dengan bathtub dan wastafel',
            'tag' => 'Promo Kamar Mandi',
            'title' => 'Kloset, Shower & Keran Mulai Rp39 Ribu',
            'text' => 'Lengkapi kamar mandi impian dengan sanitary berkualitas dan garansi resmi dari brand ternama.',
            'cta' => 'Lihat Promo',
            'url' => route('products.index', ['kategori' => 'kamar-mandi']),
        ],
        [
            'image' => 'images/hero/hero-3.jpg',
            'alt' => 'Berbagai perkakas listrik di meja kerja',
            'tag' => 'Perkakas Pro',
            'title' => 'Bor & Perkakas Listrik Diskon s.d. 40%',
            'text' => 'Peralatan tukang dan DIY dengan baterai lithium, garansi servis, dan suku cadang tersedia.',
            'cta' => 'Cek Perkakas',
            'url' => route('products.index', ['kategori' => 'perkakas']),
        ],
    ];
@endphp

<div class="hero" id="hero" aria-roledescription="carousel" aria-label="Promo utama">
    @foreach ($slides as $slide)
        <div class="slide {{ $loop->first ? 'on' : '' }}">
            <img class="bg" src="{{ asset($slide['image']) }}" alt="{{ $slide['alt'] }}">
            <div class="shade"></div>
            <div class="txt">
                <span class="tag">{{ $slide['tag'] }}</span>
                <h1>{{ $slide['title'] }}</h1>
                <p>{{ $slide['text'] }}</p>
                <a class="cta" href="{{ $slide['url'] }}">{{ $slide['cta'] }}</a>
            </div>
        </div>
    @endforeach
    <button class="arrow prev" type="button" aria-label="Banner sebelumnya">‹</button>
    <button class="arrow next" type="button" aria-label="Banner berikutnya">›</button>
</div>
<div class="dots" id="heroDots" aria-label="Pilih banner"></div>
