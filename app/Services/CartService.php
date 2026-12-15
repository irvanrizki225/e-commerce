<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Keranjang belanja berbasis session: [product_id => quantity].
 * Untuk produksi skala besar, pindahkan penyimpanan ke database
 * tanpa mengubah antarmuka service ini.
 */
class CartService
{
    private const SESSION_KEY = 'cart';

    public function add(Product $product, int $quantity = 1): void
    {
        $cart = $this->raw();
        $cart[$product->id] = min(($cart[$product->id] ?? 0) + $quantity, max(1, $product->stock));
        session()->put(self::SESSION_KEY, $cart);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $this->raw();

        if ($quantity < 1) {
            unset($cart[$productId]);
        } else {
            $cart[$productId] = $quantity;
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session()->put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function isEmpty(): bool
    {
        return $this->count() === 0;
    }

    /**
     * Baris keranjang siap tampil: produk + jumlah + subtotal per baris.
     *
     * @return Collection<int, array{product: Product, quantity: int, subtotal: int, savings: int}>
     */
    public function items(): Collection
    {
        $cart = $this->raw();

        return Product::with('category')->whereIn('id', array_keys($cart))->get()
            ->map(fn (Product $product) => [
                'product' => $product,
                'quantity' => $cart[$product->id],
                'subtotal' => $product->price * $cart[$product->id],
                'savings' => $product->savings * $cart[$product->id],
            ])
            ->sortBy(fn (array $line) => $line['product']->name)
            ->values();
    }

    public function subtotal(): int
    {
        return $this->items()->sum('subtotal');
    }

    public function savings(): int
    {
        return $this->items()->sum('savings');
    }

    public function shippingFee(): int
    {
        if ($this->isEmpty() || $this->subtotal() >= config('store.free_shipping_threshold')) {
            return 0;
        }

        return (int) config('store.shipping_fee');
    }

    public function total(): int
    {
        return $this->subtotal() + $this->shippingFee();
    }

    /** Sisa belanja menuju gratis ongkir (0 bila sudah gratis). */
    public function amountToFreeShipping(): int
    {
        return max(0, (int) config('store.free_shipping_threshold') - $this->subtotal());
    }

    /** @return array<int, int> */
    private function raw(): array
    {
        return session(self::SESSION_KEY, []);
    }
}
