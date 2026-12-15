<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Wishlist berbasis session: daftar product_id.
 */
class WishlistService
{
    private const SESSION_KEY = 'wishlist';

    /** @return bool true bila produk kini masuk wishlist */
    public function toggle(Product $product): bool
    {
        $ids = $this->ids();

        if (in_array($product->id, $ids, true)) {
            $ids = array_values(array_diff($ids, [$product->id]));
            session()->put(self::SESSION_KEY, $ids);

            return false;
        }

        $ids[] = $product->id;
        session()->put(self::SESSION_KEY, $ids);

        return true;
    }

    public function contains(int $productId): bool
    {
        return in_array($productId, $this->ids(), true);
    }

    public function count(): int
    {
        return count($this->ids());
    }

    /** @return Collection<int, Product> */
    public function products(): Collection
    {
        return Product::with('category')->active()->whereIn('id', $this->ids())->get();
    }

    /** @return array<int, int> */
    public function ids(): array
    {
        return session(self::SESSION_KEY, []);
    }
}
