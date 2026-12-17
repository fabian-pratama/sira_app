<?php

namespace App\Support;

final class PhoneNumber
{
    /** "0812-0000-0003", "+62 812...", "812..." → "6281200000003" */
    public static function normalize(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }
        if (str_starts_with($digits, '62')) {
            return $digits;
        }
        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }

    /** "6281200000003" → "081200000003" */
    public static function toLocal(string $normalized): string
    {
        return str_starts_with($normalized, '62') ? '0'.substr($normalized, 2) : $normalized;
    }

    /** "6281200000003" → "0812*****003" */
    public static function mask(string $normalized): string
    {
        $local  = self::toLocal($normalized);
        $length = strlen($local);

        if ($length <= 7) {
            return $local;
        }

        return substr($local, 0, 4).str_repeat('*', $length - 7).substr($local, -3);
    }
}