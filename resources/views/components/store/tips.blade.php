@php
    $articles = [
        ['image' => 'images/tips/tips-1.jpg', 'category' => 'Lantai & Dinding',
         'title' => 'Cara Menghitung Kebutuhan Keramik agar Tidak Kurang',
         'text' => 'Rumus sederhana luas ruangan dibagi isi per dus, plus cadangan 10% untuk potongan.'],
        ['image' => 'images/tips/tips-2.jpg', 'category' => 'Cat & Finishing',
         'title' => 'Memilih Cat Interior yang Aman untuk Keluarga',
         'text' => 'Perhatikan label rendah VOC, daya tutup, dan ketahanan terhadap jamur.'],
        ['image' => 'images/tips/tips-3.jpg', 'category' => 'Perkakas',
         'title' => 'Bor Cordless vs Bor Kabel: Mana yang Cocok?',
         'text' => 'Bandingkan torsi, baterai, dan kebutuhan proyek sebelum membeli.'],
    ];
@endphp

<section id="tips">
    <x-ui.section-heading title="Tips & Trik" />
    <div class="articles">
        @foreach ($articles as $article)
            <article class="article">
                <img src="{{ asset($article['image']) }}" alt="{{ $article['title'] }}" loading="lazy">
                <div class="t">
                    <small>{{ $article['category'] }}</small>
                    <b>{{ $article['title'] }}</b>
                    <p>{{ $article['text'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>
