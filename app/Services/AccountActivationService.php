<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AccountActivationService
{
    /**
     * Pastikan NIK + nomor WA cocok dengan data yang diinput Pengurus RT
     * dan akunnya belum diklaim.
     *
     * Pesan gagal SENGAJA dibuat satu jenis agar penyerang tidak bisa menebak
     * apakah sebuah NIK terdaftar atau sudah diklaim (anti-enumerasi).
     *
     * @throws ValidationException
     */
    public function attemptClaim(string $nik, string $phone, ?string $ip): User
    {
        $key         = 'claim:'.sha1($nik.'|'.$ip);
        $maxAttempts = (int) config('sira.claim.max_attempts');

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $minutes = (int) ceil(RateLimiter::availableIn($key) / 60);

            throw ValidationException::withMessages([
                'nik' => "Terlalu banyak percobaan. Silakan coba lagi dalam {$minutes} menit.",
            ]);
        }

        $user = User::warga()->where('nik', $nik)->first();

        $claimable = $user !== null
            && $user->is_verified
            && ! $user->isClaimed()
            && $user->phone === $phone;

        if (! $claimable) {
            RateLimiter::hit($key, (int) config('sira.claim.decay_minutes') * 60);

            throw ValidationException::withMessages([
                'nik' => 'Data tidak cocok atau akun tidak dapat diaktivasi. '
                    .'Jika akun Anda sudah aktif, silakan masuk lewat halaman Login. '
                    .'Jika data Anda benar, hubungi Pengurus RT.',
            ]);
        }

        RateLimiter::clear($key);

        return $user;
    }
}