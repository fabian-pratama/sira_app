<?php

namespace App\Enums;

enum ComplaintStatus: string
{
    case Pending  = 'pending';
    case Process  = 'process';
    case Resolved = 'resolved';

    public function label(): string
    {
        return match ($this) {
            self::Pending  => 'Menunggu',
            self::Process  => 'Diproses',
            self::Resolved => 'Selesai',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Pending  => 'yellow',
            self::Process  => 'blue',
            self::Resolved => 'green',
        };
    }
}