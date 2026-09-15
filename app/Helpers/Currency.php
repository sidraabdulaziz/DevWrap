<?php

namespace App\Helpers;

use App\Models\Setting;

class Currency
{
    public static function rate(): float
    {
        return max(0.0001, (float) Setting::get('usd_to_pkr', 278));
    }

    public static function pkrSymbol(): string
    {
        return Setting::get('currency_symbol', 'Rs.') ?: 'Rs.';
    }

    /** Format PKR amount with optional USD under/beside it */
    public static function format(float|int|string $pkr, bool $showUsd = true): string
    {
        $pkr = (float) $pkr;
        $pkrStr = self::pkrSymbol() . ' ' . number_format($pkr, 0);

        if (!$showUsd || !filter_var(Setting::get('show_usd', '1'), FILTER_VALIDATE_BOOLEAN)) {
            return $pkrStr;
        }

        $usd = $pkr / self::rate();
        $usdStr = '$' . number_format($usd, 2);

        return '<span class="price-dual">'
            . '<span class="price-pkr">' . e($pkrStr) . '</span>'
            . '<span class="price-usd">' . e($usdStr) . '</span>'
            . '</span>';
    }

    public static function formatPlain(float|int|string $pkr): string
    {
        return self::pkrSymbol() . ' ' . number_format((float) $pkr, 0);
    }
}
