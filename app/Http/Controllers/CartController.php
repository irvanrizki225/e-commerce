<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cart) {}

    public function index(): View
    {
        return view('pages.cart', ['cart' => $this->cart]);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        $quantity = $request->integer('quantity', 1);
        $this->cart->add($product, max(1, $quantity));

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->cart->update($product->id, $request->integer('quantity', 1));

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cart->remove($product->id);

        return back()->with('success', "{$product->name} dihapus dari keranjang.");
    }
}
