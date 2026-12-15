<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\OrderStatusRequest;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public const STATUSES = [
        'menunggu-pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
    ];

    public function index(Request $request): View
    {
        return view('admin.orders.index', [
            'orders' => Order::withCount('items')
                ->when($request->string('status')->toString(),
                    fn ($q, $status) => $q->where('status', $status))
                ->when($request->string('q')->trim()->toString(),
                    fn ($q, $keyword) => $q->where(function ($w) use ($keyword) {
                        $w->where('number', 'like', "%{$keyword}%")
                            ->orWhere('customer_name', 'like', "%{$keyword}%")
                            ->orWhere('customer_email', 'like', "%{$keyword}%");
                    }))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'statuses' => self::STATUSES,
            'filters' => [
                'q' => $request->string('q')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'order' => $order->load('items'),
            'statuses' => self::STATUSES,
        ]);
    }

    public function updateStatus(OrderStatusRequest $request, Order $order): RedirectResponse
    {
        $order->update(['status' => $request->string('status')->toString()]);

        return back()->with('success',
            "Status pesanan {$order->number} diubah menjadi ".self::STATUSES[$order->status].'.');
    }
}
