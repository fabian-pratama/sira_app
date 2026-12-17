<?php

namespace App\Support;

use Illuminate\Support\Carbon;

final class Period
{
    public const PATTERN = '/^\d{4}-(0[1-9]|1[0-2])$/';

    public static function isValid(?string $value): bool
    {
        return $value !== null && preg_match(self::PATTERN, $value) === 1;
    }

    public static function current(): string
    {
        return now()->format('Y-m');
    }

    /** Pakai nilai jika valid, jika tidak pakai periode bulan ini. */
    public static function orCurrent(?string $value): string
    {
        return self::isValid($value) ? $value : self::current();
    }

    /** "2026-12" → "Desember 2026" */
    public static function label(string $period): string
    {
        return Carbon::createFromFormat('!Y-m', $period)->translatedFormat('F Y');
    }
}