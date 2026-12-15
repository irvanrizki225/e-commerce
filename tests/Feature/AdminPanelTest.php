<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        $this->admin = User::factory()->admin()->create();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('admin.products.index'))->assertRedirect(route('login'));
    }

    public function test_regular_user_cannot_access_admin_panel(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.products.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.products.store'), [])->assertForbidden();
    }

    public function test_admin_can_view_dashboard_and_product_list(): void
    {
        $this->actingAs($this->admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Produk')
            ->assertSee('Pesanan Terakhir');

        $this->actingAs($this->admin)->get(route('admin.products.index'))
            ->assertOk()
            ->assertSee('Semen Portland Komposit 40 Kg')
            ->assertSee('Kelola Produk');
    }

    public function test_admin_can_create_product_with_image_upload(): void
    {
        Storage::fake('public');
        $category = Category::firstOrFail();

        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'name' => 'Produk Uji Admin',
            'category_id' => $category->id,
            'description' => 'Produk hasil pengujian panel admin.',
            'price' => '1.250.000', // titik ribuan harus dinormalisasi
            'old_price' => '1.500.000',
            'stock' => 40,
            'rating' => 4.8,
            'specs_text' => "Garansi: 2 tahun\nBerat: 5 kg",
            'image' => new UploadedFile(public_path('images/products/semen-portland-komposit-40-kg.jpg'), 'produk.jpg', 'image/jpeg', null, true),
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::where('name', 'Produk Uji Admin')->firstOrFail();
        $this->assertSame(1250000, $product->price);
        $this->assertSame('produk-uji-admin', $product->slug);
        $this->assertSame(['Garansi' => '2 tahun', 'Berat' => '5 kg'], $product->specs);
        $this->assertStringStartsWith('storage/products/', $product->image);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $product->image));

        // Produk baru langsung tampil di toko
        $this->get(route('products.show', $product))->assertOk()->assertSee('Produk Uji Admin');
    }

    public function test_admin_can_update_toggle_and_delete_product(): void
    {
        $product = Product::firstOrFail();

        $this->actingAs($this->admin)->put(route('admin.products.update', $product), [
            'name' => 'Nama Produk Diubah',
            'slug' => $product->slug,
            'sku' => $product->sku,
            'category_id' => $product->category_id,
            'price' => 99000,
            'old_price' => 120000,
            'stock' => 7,
            'rating' => 4.5,
            'is_active' => 1,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Nama Produk Diubah', 'price' => 99000]);

        $this->actingAs($this->admin)->post(route('admin.products.toggle-active', $product))->assertRedirect();
        $this->assertFalse($product->fresh()->is_active);
        $this->get(route('products.show', $product))->assertNotFound();

        $this->actingAs($this->admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_product_validation_rejects_old_price_below_price(): void
    {
        $this->actingAs($this->admin)->post(route('admin.products.store'), [
            'name' => 'Produk Harga Salah',
            'category_id' => Category::firstOrFail()->id,
            'price' => 200000,
            'old_price' => 100000,
            'stock' => 10,
        ])->assertSessionHasErrors('old_price');
    }

    public function test_admin_can_manage_categories(): void
    {
        $this->actingAs($this->admin)->post(route('admin.categories.store'), [
            'name' => 'Kategori Uji',
            'note' => 'Keterangan uji',
            'sort_order' => 9,
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::where('name', 'Kategori Uji')->firstOrFail();
        $this->assertSame('kategori-uji', $category->slug);

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::has('products')->firstOrFail();

        $this->actingAs($this->admin)->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_view_orders_and_update_status(): void
    {
        $order = Order::create([
            'number' => 'BK-TEST-001',
            'customer_name' => 'Pelanggan Uji',
            'customer_email' => 'uji@contoh.id',
            'customer_phone' => '081200000000',
            'address' => 'Jl. Pengujian No. 1',
            'payment_method' => 'transfer',
            'subtotal' => 100000,
            'shipping_fee' => 25000,
            'total' => 125000,
            'status' => 'menunggu-pembayaran',
        ]);

        $this->actingAs($this->admin)->get(route('admin.orders.index'))
            ->assertOk()->assertSee('BK-TEST-001');

        $this->actingAs($this->admin)->get(route('admin.orders.show', $order))
            ->assertOk()->assertSee('Pelanggan Uji');

        $this->actingAs($this->admin)
            ->patch(route('admin.orders.update-status', $order), ['status' => 'dikirim'])
            ->assertRedirect();

        $this->assertSame('dikirim', $order->fresh()->status);
    }

    public function test_admin_is_redirected_to_dashboard_after_login(): void
    {
        $this->post(route('login'), [
            'email' => $this->admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }
}
