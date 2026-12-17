<?php

namespace App\Enums;

use App\Models\User;

enum AccountStatus: string
{
    case Active    = 'active';
    case Unclaimed = 'unclaimed';
    case Inactive  = 'inactive';

    /** Status ditentukan dari kolom is_verified dan claimed_at. */
    public static function of(User $user): self
    {
        return match (true) {
            ! $user->is_verified => self::Inactive,
            $user->isClaimed()   => self::Active,
            default              => self::Unclaimed,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Active    => 'Aktif',
            self::Unclaimed => 'Belum Diklaim',
            self::Inactive  => 'Nonaktif',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Active    => 'green',
            self::Unclaimed => 'yellow',
            self::Inactive  => 'red',
        };
    }
}