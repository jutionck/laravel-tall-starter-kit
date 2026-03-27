<?php

namespace App\Support;

class CurrencyFormatter
{
    public static function idr(mixed $amount, bool $withSymbol = true, int $decimals = 0): string
    {
        $value = is_numeric($amount) ? (float) $amount : 0.0;
        $formatted = number_format($value, $decimals, ',', '.');

        return $withSymbol ? 'Rp ' . $formatted : $formatted;
    }
}
