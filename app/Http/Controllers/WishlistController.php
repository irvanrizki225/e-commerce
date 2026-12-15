<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\WishlistService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class WishlistController extends Controller
{
    public function __construct(private readonly WishlistService $wishlist) {}

    public function index(): View
    {
        return view('pages.wishlist', ['products' => $this->wishlist->products()]);
    }

    public function toggle(Product $product): RedirectResponse
    {
        $added = $this->wishlist->toggle($product);

        return back()->with('success', $added
            ? "{$product->name} masuk wishlist."
            : "{$product->name} dihapus dari wishlist.");
    }
}
