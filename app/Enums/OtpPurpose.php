<?php

namespace App\Enums;

enum OtpPurpose: string
{
    case Claim         = 'claim';
    case ResetPassword = 'reset_password';

    public function label(): string
    {
        return match ($this) {
            self::Claim         => 'Aktivasi Akun',
            self::ResetPassword => 'Reset Kata Sandi',
        };
    }
}