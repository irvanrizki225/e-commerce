<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
    }

    public function test_homepage_shows_categories_flash_sale_and_products(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Belanja per Kategori')
            ->assertSee('Flash Sale')
            ->assertSee('Semen Portland Komposit 40 Kg');
    }

    public function test_catalog_can_filter_by_category_and_search(): void
    {
        $this->get(route('products.index', ['kategori' => 'kamar-mandi']))
            ->assertOk()
            ->assertSee('Keran Wastafel Chrome Single Lever')
            ->assertDontSee('Bor Cordless 20V Brushless');

        $this->get(route('products.index', ['q' => 'bor']))
            ->assertOk()
            ->assertSee('Bor Cordless 20V Brushless');
    }

    public function test_product_detail_page(): void
    {
        $product = Product::where('slug', 'bor-cordless-20v-brushless-2-baterai')->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Rp749.000')
            ->assertSee('Spesifikasi Produk')
            ->assertSee('Beli Sekarang');
    }

    public function test_guest_can_add_to_cart_and_checkout(): void
    {
        $product = Product::where('slug', 'keran-wastafel-chrome-single-lever')->firstOrFail();

        $this->post(route('cart.store', $product), ['quantity' => 2])
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Rp518.000');

        $this->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Uji',
            'customer_email' => 'uji@contoh.id',
            'customer_phone' => '081200000000',
            'address' => 'Jl. Pengujian No. 1, Jakarta',
            'payment_method' => 'transfer',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'customer_email' => 'uji@contoh.id',
            'subtotal' => 518000,
            'shipping_fee' => 0, // di atas ambang gratis ongkir
            'total' => 518000,
        ]);
        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
    }

    public function test_shipping_fee_applies_below_free_shipping_threshold(): void
    {
        $product = Product::where('slug', 'semen-portland-komposit-40-kg')->firstOrFail();

        $this->post(route('cart.store', $product), ['quantity' => 1]);
        $this->post(route('checkout.store'), [
            'customer_name' => 'Pelanggan Uji',
            'customer_email' => 'uji@contoh.id',
            'customer_phone' => '081200000000',
            'address' => 'Jl. Pengujian No. 1, Jakarta',
            'payment_method' => 'qris',
        ]);

        $this->assertDatabaseHas('orders', [
            'subtotal' => 58500,
            'shipping_fee' => 25000,
            'total' => 83500,
        ]);
    }

    public function test_wishlist_toggle(): void
    {
        $product = Product::firstOrFail();

        $this->post(route('wishlist.toggle', $product))->assertRedirect();
        $this->get(route('wishlist.index'))->assertOk()->assertSee($product->name);

        $this->post(route('wishlist.toggle', $product))->assertRedirect();
        $this->get(route('wishlist.index'))->assertOk()->assertSee('Wishlist masih kosong');
    }

    public function test_catalog_seeder_creates_categories_and_products(): void
    {
        $this->assertSame(8, Category::count());
        $this->assertSame(12, Product::count());
    }
}
