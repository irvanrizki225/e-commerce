<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => $request->string('q')->trim()->toString(),
            'kategori' => $request->string('kategori')->toString(),
            'urut' => $request->string('urut', 'terlaris')->toString(),
            'promo' => $request->boolean('promo'),
        ];

        return view('pages.catalog', [
            'products' => Product::with('category')->active()
                ->search($filters['q'] ?: null)
                ->inCategory($filters['kategori'] ?: null)
                ->promoOnly($filters['promo'])
                ->sorted($filters['urut'])
                ->paginate(12)
                ->withQueryString(),
            'categories' => Category::withCount('products')->orderBy('sort_order')->get(),
            'activeCategory' => Category::where('slug', $filters['kategori'])->first(),
            'filters' => $filters,
        ]);
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);
        $product->load('category');

        return view('pages.product-detail', [
            'product' => $product,
            'relatedProducts' => Product::with('category')->active()
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->sorted('terlaris')->take(5)->get(),
        ]);
    }
}
