<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong. Pilih produk dulu, yuk.');
        }

        return view('pages.checkout', ['cart' => $this->cart]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $order = DB::transaction(function () use ($request) {
            $order = Order::create([
                ...$request->validated(),
                'user_id' => $request->user()?->id,
                'number' => 'BK-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'subtotal' => $this->cart->subtotal(),
                'shipping_fee' => $this->cart->shippingFee(),
                'total' => $this->cart->total(),
                'status' => 'menunggu-pembayaran',
            ]);

            foreach ($this->cart->items() as $line) {
                $order->items()->create([
                    'product_id' => $line['product']->id,
                    'product_name' => $line['product']->name,
                    'price' => $line['product']->price,
                    'quantity' => $line['quantity'],
                ]);
                $line['product']->decrement('stock', $line['quantity']);
                $line['product']->increment('sold', $line['quantity']);
            }

            return $order;
        });

        $this->cart->clear();

        return redirect()->route('checkout.success', $order->number);
    }

    public function success(string $number): View
    {
        return view('pages.checkout-success', [
            'order' => Order::with('items')->where('number', $number)->firstOrFail(),
        ]);
    }
}
