<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\CartService;
use App\Services\WishlistService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data bersama untuk header/footer di semua halaman toko.
        View::composer(['components.layouts.app', 'components.layouts.auth'], function ($view) {
            $view->with([
                'cartCount' => app(CartService::class)->count(),
                'wishlistCount' => app(WishlistService::class)->count(),
                'navCategories' => Schema::hasTable('categories')
                    ? Category::orderBy('sort_order')->get()
                    : collect(),
                'currentStore' => session('store', config('store.stores.0')),
            ]);
        });
    }
}
