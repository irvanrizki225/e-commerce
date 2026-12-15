<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\SalesReportService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSalesReportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->admin()->create();
        $category = Category::create(['name' => 'Perkakas', 'slug' => 'perkakas']);
        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Bor Listrik Uji',
            'slug' => 'bor-listrik-uji',
            'sku' => 'UJI-001',
            'price' => 500000,
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    private function makeOrder(array $overrides = [], int $quantity = 2): Order
    {
        $order = Order::create(array_merge([
            'number' => 'BK-'.uniqid(),
            'customer_name' => 'Pelanggan Uji',
            'customer_email' => 'uji@contoh.id',
            'customer_phone' => '081200000000',
            'address' => 'Jl. Pengujian No. 1',
            'payment_method' => 'transfer',
            'subtotal' => 1000000,
            'shipping_fee' => 25000,
            'total' => 1025000,
            'status' => 'selesai',
        ], $overrides));

        $order->items()->create([
            'product_id' => $this->product->id,
            'product_name' => $this->product->name,
            'price' => 500000,
            'quantity' => $quantity,
        ]);

        return $order;
    }

    public function test_admin_can_view_sales_report_with_summary(): void
    {
        $this->makeOrder();
        $this->makeOrder(['status' => 'menunggu-pembayaran', 'total' => 525000, 'subtotal' => 500000], 1);
        $this->makeOrder(['status' => 'dibatalkan', 'total' => 9990000]);

        $this->actingAs($this->admin)
            ->get(route('admin.reports.sales', ['periode' => 'hari-ini']))
            ->assertOk()
            ->assertSee('Laporan Penjualan')
            // Pendapatan = 1.025.000 + 525.000; pesanan dibatalkan tidak dihitung.
            ->assertSee('Rp1.550.000')
            ->assertSee('Bor Listrik Uji')
            ->assertSee('Perkakas')
            ->assertSee('Transfer Bank');
    }

    public function test_regular_user_cannot_view_sales_report_or_export(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.reports.sales'))->assertForbidden();
        $this->actingAs($user)->get(route('admin.reports.sales.export'))->assertForbidden();
    }

    public function test_summary_excludes_cancelled_and_out_of_period_orders(): void
    {
        $this->makeOrder();
        $this->makeOrder(['status' => 'dibatalkan']);
        $old = $this->makeOrder();
        $old->forceFill(['created_at' => now()->subDays(60)])->save();

        $report = app(SalesReportService::class);
        [$from, $to] = $report->resolvePeriod('30-hari');
        $summary = $report->summary($from, $to);

        $this->assertSame(1025000, $summary['revenue']);
        $this->assertSame(1, $summary['orders']);
        $this->assertSame(2, $summary['items']);
        $this->assertSame(1025000, $summary['average']);
        $this->assertSame(1, $summary['cancelled']);
    }

    public function test_daily_series_fills_empty_days_with_zero(): void
    {
        $this->makeOrder();

        $report = app(SalesReportService::class);
        $series = $report->dailySeries(
            CarbonImmutable::today()->subDays(6),
            CarbonImmutable::today(),
        );

        $this->assertCount(7, $series);
        $this->assertSame(0, $series[0]['revenue']);
        $this->assertSame(1025000, $series[6]['revenue']);
        $this->assertSame(1, $series[6]['orders']);
    }

    public function test_custom_period_filters_orders(): void
    {
        $recent = $this->makeOrder(['number' => 'BK-RECENT']);
        $old = $this->makeOrder(['number' => 'BK-OLD']);
        $old->forceFill(['created_at' => now()->subDays(10)])->save();

        $this->actingAs($this->admin)->get(route('admin.reports.sales', [
            'periode' => 'kustom',
            'dari' => now()->subDays(2)->toDateString(),
            'sampai' => now()->toDateString(),
        ]))->assertOk()
            ->assertSee('BK-RECENT')
            ->assertDontSee('BK-OLD');
    }

    public function test_export_downloads_csv_for_period(): void
    {
        $this->makeOrder(['number' => 'BK-EXPORT-1']);
        $old = $this->makeOrder(['number' => 'BK-EXPORT-OLD']);
        $old->forceFill(['created_at' => now()->subDays(60)])->save();

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.sales.export', ['periode' => '7-hari']));

        $response->assertOk();
        $this->assertStringContainsString(
            'laporan-penjualan-',
            $response->headers->get('content-disposition') ?? ''
        );

        $csv = $response->streamedContent();
        $this->assertStringContainsString('Nomor Pesanan', $csv);
        $this->assertStringContainsString('BK-EXPORT-1', $csv);
        $this->assertStringContainsString('1025000', $csv);
        $this->assertStringNotContainsString('BK-EXPORT-OLD', $csv);
    }

    public function test_invalid_custom_range_is_rejected(): void
    {
        $this->actingAs($this->admin)->get(route('admin.reports.sales', [
            'periode' => 'kustom',
            'dari' => '2026-12-10',
            'sampai' => '2026-12-01',
        ]))->assertSessionHasErrors('sampai');
    }
}
