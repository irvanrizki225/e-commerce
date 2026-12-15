<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'categories' => Category::withCount('products')->orderBy('sort_order')->get(),
            'flashSaleProducts' => Product::with('category')->active()
                ->promoOnly(true)->sorted('diskon')->take(5)->get(),
            'popularProducts' => Product::with('category')->active()
                ->sorted('terlaris')->take(10)->get(),
        ]);
    }
}
