<?php

namespace App\Enums;

enum DueStatus: string
{
    case Unpaid = 'unpaid';
    case Paid   = 'paid';

    public function label(): string
    {
        return match ($this) {
            self::Unpaid => 'Belum Lunas',
            self::Paid   => 'Lunas',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Unpaid => 'red',
            self::Paid   => 'green',
        };
    }
}