@php
    $services = [
        ['icon' => '🚚', 'title' => 'Pengiriman Cepat', 'text' => 'Antar material berat ke lokasi proyek, gratis ongkir untuk belanja di atas Rp500 ribu.'],
        ['icon' => '🔧', 'title' => 'Instalasi & Servis', 'text' => 'Teknisi bersertifikat untuk AC, water heater, dan sanitary dengan garansi pemasangan.'],
        ['icon' => '🎨', 'title' => 'Konsultasi Warna', 'text' => 'Bantu pilih warna cat dan padu padan lantai bersama konsultan interior, gratis.'],
        ['icon' => '🛡️', 'title' => 'Garansi Resmi', 'text' => 'Semua produk bergaransi resmi brand dan bisa retur 14 hari bila ada cacat produksi.'],
    ];
@endphp

<section id="layanan">
    <x-ui.section-heading title="Layanan Kami" />
    <div class="services">
        @foreach ($services as $service)
            <div class="service">
                <span class="ic">{{ $service['icon'] }}</span>
                <b>{{ $service['title'] }}</b>
                <p>{{ $service['text'] }}</p>
            </div>
        @endforeach
    </div>
</section>
