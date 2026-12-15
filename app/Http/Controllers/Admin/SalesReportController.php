<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SalesReportRequest;
use App\Services\SalesReportService;
use Carbon\CarbonImmutable;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SalesReportController extends Controller
{
    public function __construct(private readonly SalesReportService $report) {}

    public function index(SalesReportRequest $request): View
    {
        [$period, $from, $to] = $this->period($request);

        return view('admin.reports.sales', [
            'periods' => SalesReportService::PERIODS,
            'period' => $period,
            'from' => $from,
            'to' => $to,
            'summary' => $this->report->summary($from, $to),
            'daily' => $this->report->dailySeries($from, $to),
            'byStatus' => $this->report->byStatus($from, $to, OrderController::STATUSES),
            'byPayment' => $this->report->byPaymentMethod($from, $to),
            'topProducts' => $this->report->topProducts($from, $to),
            'topCategories' => $this->report->topCategories($from, $to),
            'recentOrders' => $this->report->ordersQuery($from, $to)
                ->withCount('items')->latest()->limit(10)->get(),
            'statuses' => OrderController::STATUSES,
        ]);
    }

    /** Unduh CSV pesanan dalam periode (semua status, angka mentah). */
    public function export(SalesReportRequest $request): StreamedResponse
    {
        [, $from, $to] = $this->period($request);
        $filename = "laporan-penjualan-{$from->toDateString()}-{$to->toDateString()}.csv";

        return response()->streamDownload(function () use ($from, $to) {
            $out = fopen('php://output', 'w');
            // BOM agar Excel membaca UTF-8 dengan benar.
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Nomor Pesanan', 'Tanggal', 'Pelanggan', 'Email', 'Metode Pembayaran',
                'Status', 'Subtotal', 'Ongkir', 'Total']);

            $this->report->ordersQuery($from, $to)
                ->orderBy('created_at')
                ->chunk(200, function ($orders) use ($out) {
                    foreach ($orders as $order) {
                        fputcsv($out, [
                            $order->number,
                            $order->created_at->format('Y-m-d H:i'),
                            $order->customer_name,
                            $order->customer_email,
                            $order->payment_label,
                            OrderController::STATUSES[$order->status] ?? $order->status,
                            $order->subtotal,
                            $order->shipping_fee,
                            $order->total,
                        ]);
                    }
                });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array{0: string, 1: CarbonImmutable, 2: CarbonImmutable} */
    private function period(SalesReportRequest $request): array
    {
        $period = $request->string('periode')->toString() ?: '30-hari';
        [$from, $to] = $this->report->resolvePeriod(
            $period,
            $request->string('dari')->toString() ?: null,
            $request->string('sampai')->toString() ?: null,
        );

        return [$period, $from, $to];
    }
}
