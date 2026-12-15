<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Mengisi kategori & produk contoh dari database/seeders/data/catalog.json.
 * Ganti isi file JSON itu dengan katalog toko Anda, lalu jalankan ulang:
 * php artisan db:seed --class=CatalogSeeder
 */
class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/catalog.json')), true);

        $categories = collect($data['categories'])->mapWithKeys(function (array $item, int $index) {
            $category = Category::updateOrCreate(
                ['slug' => $item['slug']],
                ['name' => $item['name'], 'note' => $item['note'] ?? null, 'image' => $item['image'], 'sort_order' => $index],
            );

            return [$item['name'] => $category];
        });

        foreach ($data['products'] as $item) {
            Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['category']]->id,
                    'name' => $item['name'],
                    'sku' => 'BK-'.str_pad((string) $item['id'], 4, '0', STR_PAD_LEFT),
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'old_price' => $item['old_price'],
                    'stock' => 25 + ($item['id'] * 7) % 120,
                    'rating' => $item['rating'],
                    'sold' => $item['sold'],
                    'image' => $item['image'],
                    'specs' => [
                        'Kategori' => $item['category'],
                        'Garansi' => 'Garansi resmi 1 tahun',
                        'Pengiriman' => 'Armada toko / ekspedisi',
                        'Retur' => '14 hari untuk cacat produksi',
                    ],
                    'is_active' => true,
                ],
            );
        }
    }
}
