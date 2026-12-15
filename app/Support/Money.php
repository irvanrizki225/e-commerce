<?php

namespace App\Support;

/**
 * Format mata uang Rupiah: Rp1.234.567 (titik ribuan, tanpa koma).
 */
final class Money
{
    public static function format(int|float $amount): string
    {
        return 'Rp'.number_format((float) $amount, 0, ',', '.');
    }

    public static function compact(int|float $amount): string
    {
        if ($amount >= 1_000_000) {
            return 'Rp'.rtrim(rtrim(number_format($amount / 1_000_000, 1, ',', '.'), '0'), ',').' jt';
        }

        if ($amount >= 1_000) {
            return 'Rp'.number_format($amount / 1_000, 0, ',', '.').' rb';
        }

        return self::format($amount);
    }
}
