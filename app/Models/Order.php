<?php

namespace App\Models;

use App\Support\Money;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'number', 'customer_name', 'customer_email', 'customer_phone',
        'address', 'payment_method', 'subtotal', 'shipping_fee', 'total', 'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'integer',
            'shipping_fee' => 'integer',
            'total' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected function formattedTotal(): Attribute
    {
        return Attribute::get(fn (): string => Money::format($this->total));
    }

    protected function paymentLabel(): Attribute
    {
        return Attribute::get(fn (): string => config("store.payment_methods.{$this->payment_method}", $this->payment_method));
    }
}
