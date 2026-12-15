<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Identitas Toko
    |--------------------------------------------------------------------------
    | Ubah nama, tagline, dan kontak toko di sini. Semua tampilan (header,
    | footer, halaman login) membaca konfigurasi ini.
    */
    'name' => env('STORE_NAME', 'BangunKu'),
    'tagline' => 'SUPERMARKET BAHAN BANGUNAN',
    'hotline' => '0812 0000 0000',
    'email' => 'halo@bangunku.example',

    // Gratis ongkir bila subtotal mencapai nilai ini (Rupiah).
    'free_shipping_threshold' => 500_000,
    'shipping_fee' => 25_000,

    'stores' => [
        'BANGUNKU PUSAT — JAKARTA',
        'BANGUNKU BSD — TANGERANG',
        'BANGUNKU DEPOK — MARGONDA',
        'BANGUNKU BEKASI — HARAPAN INDAH',
        'BANGUNKU SURABAYA — WARU',
    ],

    'brands' => ['DULUX', 'TOTO', 'Panasonic', 'SHARP', 'Bosch', 'Roman', 'San-Ei', 'Philips'],

    'payment_methods' => [
        'transfer' => 'Transfer Bank',
        'qris' => 'QRIS',
        'kartu-kredit' => 'Kartu Kredit / Cicilan 0%',
        'e-wallet' => 'E-Wallet',
        'cod' => 'Bayar di Tempat (COD)',
    ],
];
