<?php

namespace App\Support;

final class Rupiah
{
    /** 50000 → "Rp 50.000" */
    public static function format(int|float|string|null $amount): string
    {
        return 'Rp '.number_format((float) $amount, 0, ',', '.');
    }
}