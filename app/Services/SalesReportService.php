<?php

namespace App\Services;

use App\Models\Order;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Laporan penjualan panel admin.
 *
 * Definisi angka: "pendapatan" adalah total pesanan yang TIDAK dibatalkan
 * (termasuk yang masih menunggu pembayaran) dalam periode terpilih.
 * Pesanan dibatalkan hanya dihitung pada rincian status.
 */
class SalesReportService
{
    public const PERIODS = [
        'hari-ini' => 'Hari Ini',
        '7-hari' => '7 Hari Terakhir',
        '30-hari' => '30 Hari Terakhir',
        'bulan-ini' => 'Bulan Ini',
        'kustom' => 'Rentang Kustom',
    ];

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} [mulai, selesai] inklusif per hari */
    public function resolvePeriod(string $period, ?string $from = null, ?string $to = null): array
    {
        $today = CarbonImmutable::today();

        return match ($period) {
            'hari-ini' => [$today, $today],
            '7-hari' => [$today->subDays(6), $today],
            'bulan-ini' => [$today->startOfMonth(), $today],
            'kustom' => [
                $from ? CarbonImmutable::parse($from) : $today->subDays(29),
                $to ? CarbonImmutable::parse($to) : $today,
            ],
            default => [$today->subDays(29), $today], // 30-hari
        };
    }

    /** Pesanan dalam periode (semua status). */
    public function ordersQuery(CarbonImmutable $from, CarbonImmutable $to): Builder
    {
        return Order::query()
            ->whereBetween('created_at', [$from->startOfDay(), $to->endOfDay()]);
    }

    /** Pesanan yang dihitung sebagai penjualan (tidak dibatalkan). */
    public function salesQuery(CarbonImmutable $from, CarbonImmutable $to): Builder
    {
        return $this->ordersQuery($from, $to)->where('status', '!=', 'dibatalkan');
    }

    public function summary(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $sales = $this->salesQuery($from, $to);
        $revenue = (int) (clone $sales)->sum('total');
        $orders = (int) (clone $sales)->count();

        return [
            'revenue' => $revenue,
            'orders' => $orders,
            'items' => (int) DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->whereBetween('orders.created_at', [$from->startOfDay(), $to->endOfDay()])
                ->where('orders.status', '!=', 'dibatalkan')
                ->sum('order_items.quantity'),
            'average' => $orders > 0 ? intdiv($revenue, $orders) : 0,
            'shipping' => (int) (clone $sales)->sum('shipping_fee'),
            'cancelled' => (int) $this->ordersQuery($from, $to)
                ->where('status', 'dibatalkan')->count(),
        ];
    }

    /**
     * Seri pendapatan per hari untuk grafik batang. Hari tanpa penjualan
     * tetap muncul dengan nilai 0 agar sumbu waktu utuh.
     *
     * @return list<array{date: string, label: string, revenue: int, orders: int}>
     */
    public function dailySeries(CarbonImmutable $from, CarbonImmutable $to): array
    {
        $rows = $this->salesQuery($from, $to)
            ->selectRaw('DATE(created_at) as day, SUM(total) as revenue, COUNT(*) as orders')
            ->groupBy('day')
            ->get()
            ->keyBy('day');

        $series = [];
        for ($day = $from; $day->lessThanOrEqualTo($to); $day = $day->addDay()) {
            $row = $rows->get($day->toDateString());
            $series[] = [
                'date' => $day->toDateString(),
                'label' => $day->translatedFormat('d M'),
                'revenue' => (int) ($row->revenue ?? 0),
                'orders' => (int) ($row->orders ?? 0),
            ];
        }

        return $series;
    }

    /** Rincian jumlah & nilai pesanan per status (termasuk dibatalkan). */
    public function byStatus(CarbonImmutable $from, CarbonImmutable $to, array $statuses): Collection
    {
        $rows = $this->ordersQuery($from, $to)
            ->selectRaw('status, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        return collect($statuses)->map(fn (string $label, string $status) => (object) [
            'status' => $status,
            'label' => $label,
            'orders' => (int) ($rows->get($status)->orders ?? 0),
            'revenue' => (int) ($rows->get($status)->revenue ?? 0),
        ])->values();
    }

    /** Rincian penjualan per metode pembayaran. */
    public function byPaymentMethod(CarbonImmutable $from, CarbonImmutable $to): Collection
    {
        return $this->salesQuery($from, $to)
            ->selectRaw('payment_method, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->orderByDesc('revenue')
            ->get()
            ->map(fn ($row) => (object) [
                'label' => config("store.payment_methods.{$row->payment_method}", $row->payment_method),
                'orders' => (int) $row->orders,
                'revenue' => (int) $row->revenue,
            ]);
    }

    /** Produk terlaris berdasarkan pendapatan (snapshot nama & harga di order_items). */
    public function topProducts(CarbonImmutable $from, CarbonImmutable $to, int $limit = 5): Collection
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->whereBetween('orders.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('order_items.product_name as name,
                         SUM(order_items.quantity) as quantity,
                         SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('order_items.product_name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get();
    }

    /** Kategori terlaris berdasarkan pendapatan (lewat relasi produk saat ini). */
    public function topCategories(CarbonImmutable $from, CarbonImmutable $to, int $limit = 5): Collection
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->join('categories', 'categories.id', '=', 'products.category_id')
            ->whereBetween('orders.created_at', [$from->startOfDay(), $to->endOfDay()])
            ->where('orders.status', '!=', 'dibatalkan')
            ->selectRaw('categories.name as name,
                         SUM(order_items.quantity) as quantity,
                         SUM(order_items.price * order_items.quantity) as revenue')
            ->groupBy('categories.name')
            ->orderByDesc('revenue')
            ->limit($limit)
            ->get();
    }
}
