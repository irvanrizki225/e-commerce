<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'name', 'slug', 'sku', 'description',
        'price', 'old_price', 'stock', 'rating', 'sold', 'image', 'specs', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'old_price' => 'integer',
            'stock' => 'integer',
            'sold' => 'integer',
            'rating' => 'float',
            'specs' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /* ---------- Accessor tampilan ---------- */

    protected function discountPercent(): Attribute
    {
        return Attribute::get(fn (): int => $this->old_price > $this->price
            ? (int) round((1 - $this->price / $this->old_price) * 100)
            : 0);
    }

    protected function savings(): Attribute
    {
        return Attribute::get(fn (): int => max(0, $this->old_price - $this->price));
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn (): string => Money::format($this->price));
    }

    protected function formattedOldPrice(): Attribute
    {
        return Attribute::get(fn (): string => Money::format($this->old_price));
    }

    protected function inStock(): Attribute
    {
        return Attribute::get(fn (): bool => $this->stock > 0);
    }

    /* ---------- Scope katalog ---------- */

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where(function (Builder $w) use ($keyword) {
            $w->where('name', 'like', "%{$keyword}%")
                ->orWhere('description', 'like', "%{$keyword}%")
                ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', "%{$keyword}%"));
        }));
    }

    public function scopeInCategory(Builder $query, ?string $categorySlug): Builder
    {
        return $query->when($categorySlug && $categorySlug !== 'semua',
            fn (Builder $q) => $q->whereHas('category', fn (Builder $c) => $c->where('slug', $categorySlug)));
    }

    public function scopePromoOnly(Builder $query, bool $promoOnly): Builder
    {
        return $query->when($promoOnly, fn (Builder $q) => $q->whereColumn('old_price', '>', 'price'));
    }

    public function scopeSorted(Builder $query, ?string $sort): Builder
    {
        return match ($sort) {
            'harga-terendah' => $query->orderBy('price'),
            'harga-tertinggi' => $query->orderByDesc('price'),
            'rating' => $query->orderByDesc('rating')->orderByDesc('sold'),
            'diskon' => $query->orderByRaw('(old_price - price) * 1.0 / old_price DESC'),
            default => $query->orderByDesc('sold'), // terlaris
        };
    }
}
