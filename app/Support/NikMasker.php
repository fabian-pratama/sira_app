<?php

namespace App\Support;

final class NikMasker
{
    /** "3372000000000003" → "3372********0003" */
    public static function mask(string $nik): string
    {
        $length = strlen($nik);

        if ($length <= 8) {
            return str_repeat('*', $length);
        }

        return substr($nik, 0, 4).str_repeat('*', $length - 8).substr($nik, -4);
    }
}