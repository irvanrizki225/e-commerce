# BangunKu — Template E-Commerce Laravel

Template toko online **supermarket bahan bangunan** (gaya seperti Mitra10) berbasis
**Laravel 12 + Blade Components**. Semua tampilan dibangun dari komponen yang bisa
dipakai ulang, data produk tersimpan di database, dan alur belanja (keranjang →
checkout → pesanan) sudah berfungsi penuh.

## Halaman yang tersedia

| Halaman | URL | Keterangan |
|---|---|---|
| Beranda | `/` | Carousel promo, kategori, flash sale + hitung mundur, produk terlaris, banner, brand, layanan, tips, newsletter |
| Katalog | `/produk` | Filter kategori, pencarian, promo saja, pengurutan, pagination |
| Detail produk | `/produk/{slug}` | Galeri, harga & hemat, qty picker, tambah keranjang, beli sekarang, wishlist, spesifikasi, produk terkait |
| Keranjang | `/keranjang` | Ubah jumlah, hapus item, progres gratis ongkir, ringkasan belanja |
| Checkout | `/checkout` | Data penerima, metode pembayaran, ringkasan |
| Sukses | `/checkout/sukses/{nomor}` | Nomor pesanan dan rincian total |
| Masuk | `/masuk` | Login email + kata sandi, ingat saya |
| Daftar | `/daftar` | Registrasi akun baru |
| Akun | `/akun` | Profil, pesanan terakhir, keluar |
| Wishlist | `/wishlist` | Produk tersimpan |
| Panel admin | `/admin` | Dashboard statistik, kelola produk & kategori (CRUD + unggah gambar), kelola pengguna (peran admin/pelanggan, aktif/nonaktif, reset kata sandi), kelola pesanan & status, laporan penjualan (periode, grafik harian, produk/kategori terlaris, ekspor CSV) — khusus admin |

## Cara menjalankan

Syarat: PHP 8.2+ dan Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Buka <http://127.0.0.1:8000>. CSS/JS adalah file statis di `public/css/app.css`
dan `public/js/app.js` — tidak perlu `npm install` atau proses build.

**Akun demo**: pelanggan `demo@bangunku.id` / `password` (`DemoUserSeeder`) dan
admin `admin@bangunku.id` / `password` (`AdminUserSeeder`, `is_admin = true`).
Login admin langsung diarahkan ke `/admin`; pengguna biasa menerima 403 di panel
admin. Hapus kedua seeder dan kotak info demo di halaman login sebelum produksi.

## Struktur clean code

```
app/
  Http/Controllers/     Home, Product, Cart, Checkout, Wishlist, Account, Auth/*
                        Admin/* (Dashboard, Product, Category, Order, User, SalesReport)
  Http/Middleware/      EnsureUserIsAdmin (alias route: admin)
  Http/Requests/        Validasi login, registrasi, checkout (Form Request)
  Models/               Category, Product, Order, OrderItem
  Services/             CartService & WishlistService (session, mudah dipindah ke DB)
  Support/Money.php     Format Rupiah Rp1.234.567
config/store.php        Nama toko, hotline, daftar toko, ongkir, brand, pembayaran
database/
  migrations/           categories, products, orders, order_items
  seeders/              CatalogSeeder (dari data/catalog.json) + DemoUserSeeder
resources/views/
  components/
    layouts/            app (kerangka toko), auth
    store/              topbar, header, footer, bottom-nav, hero-carousel,
                        quick-strip, category-card, product-card, flash-sale,
                        promo-banners, brand-strip, services, tips, newsletter
    ui/                 section-heading, rating, alert, breadcrumb,
                        empty-state, form-input, qty-picker, pagination
    cart/               summary (ringkasan belanja + gratis ongkir)
    admin/              stat-card, product-form, category-form, user-form, bar-chart
  admin/                dashboard, products/*, categories/*, orders/*
  pages/                home, catalog, product-detail, cart, checkout,
                        checkout-success, wishlist, account, auth/login, auth/register
public/
  css/app.css           Seluruh tampilan (variabel warna di :root)
  js/app.js             Carousel, hitung mundur, qty picker, toast
  images/               hero, banners, categories, products, tips
routes/web.php          Semua rute bernama (home, products.show, cart.store, …)
```

Prinsipnya: halaman (`pages/*`) hanya menyusun komponen dan menampilkan data dari
controller; logika keranjang/wishlist ada di `Services`; query katalog memakai
scope di model `Product` (`search`, `inCategory`, `promoOnly`, `sorted`).

## Cara menyesuaikan

- **Nama & identitas toko** — `config/store.php` (`name`, `tagline`, `hotline`,
  daftar `stores`, ambang gratis ongkir, metode pembayaran).
- **Warna** — variabel `--navy`, `--blue`, `--red` di atas `public/css/app.css`.
- **Produk & kategori** — kelola lewat panel admin `/admin` (tambah/ubah/hapus,
  unggah gambar, aktif/nonaktif, stok, harga coret, spesifikasi), atau edit
  `database/seeders/data/catalog.json` lalu `php artisan db:seed --class=CatalogSeeder`
  untuk data awal. Gambar unggahan admin tersimpan di `storage/app/public`
  (perlu `php artisan storage:link`).
- **Banner promo** — array `$slides` di `components/store/hero-carousel.blade.php`
  dan `$banners` di `components/store/promo-banners.blade.php`.
- **Database lain** — ganti `DB_CONNECTION` di `.env` (MySQL/PostgreSQL), migrasi
  dan seeder tetap sama.

## Catatan

- Pembayaran masih simulasi: pesanan tersimpan dengan status
  `menunggu-pembayaran`. Hubungkan ke payment gateway (Midtrans, Xendit, dll.)
  di `CheckoutController` untuk produksi.
- Keranjang & wishlist berbasis session. Untuk multi-device, pindahkan
  penyimpanan di `CartService`/`WishlistService` ke database tanpa mengubah
  controller dan tampilan.
- Lupa kata sandi belum diaktifkan; gunakan fitur bawaan Laravel
  (`password.request`) bila diperlukan.

## Testing

```bash
php artisan test
```

41 test mencakup beranda, filter & pencarian katalog, detail produk, alur
keranjang → checkout (termasuk gratis ongkir), wishlist, login, registrasi, dan
panel admin (hak akses, CRUD produk + unggah gambar, kategori, status pesanan,
kelola pengguna termasuk pengaman akun sendiri dan akun nonaktif tidak bisa masuk,
laporan penjualan termasuk ekspor CSV dan pengecualian pesanan dibatalkan).

## Deploy ke VPS (Docker)

Satu container ringan (PHP 8.3 + SQLite, tanpa Redis/queue/scheduler):

```bash
cp .env.example .env   # sesuaikan: APP_ENV=production, APP_DEBUG=false,
                       # APP_URL=https://domain-anda, APP_KEY, ADMIN_PASSWORD
docker compose build
docker compose up -d
docker compose exec app php artisan db:seed --force   # sekali saja di awal
```

- Aplikasi mendengarkan di `127.0.0.1:8003` (ubah lewat `APP_PORT`); publikasikan
  lewat reverse proxy HTTPS (Caddy/Nginx) ke port tersebut.
- Database SQLite dan unggahan gambar persisten di volume `app-storage`.
- Entrypoint menjalankan migrasi + cache config/route/view tiap start;
  seeding tidak otomatis agar kata sandi tidak ter-reset.
- Kata sandi akun seed diambil dari `ADMIN_PASSWORD` / `DEMO_PASSWORD` di `.env`
  (fallback `password` hanya untuk lokal — jangan pakai di produksi).
- Batas memori container 384 MB (`mem_limit` di `docker-compose.yml`).
