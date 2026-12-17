<?php

namespace App\Services;

use App\Enums\OtpPurpose;
use App\Exceptions\OtpException;
use App\Exceptions\WhatsAppException;
use App\Models\AccountOtp;
use App\Models\User;
use App\Services\Whatsapp\WhatsAppGateway;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class WhatsAppOtpService
{
    public function __construct(private readonly WhatsAppGateway $gateway)
    {
    }

    /**
     * Buat OTP baru, simpan HASH-nya, lalu kirim ke WhatsApp warga.
     *
     * @throws OtpException
     */
    public function issue(User $user, OtpPurpose $purpose, ?string $ip = null): AccountOtp
    {
        $wait = $this->cooldownRemaining($user, $purpose);
        if ($wait > 0) {
            throw new OtpException("Mohon tunggu {$wait} detik sebelum meminta kode baru.");
        }

        $sentLastHour = $user->accountOtps()
            ->where('purpose', $purpose->value)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($sentLastHour >= (int) config('sira.otp.max_per_hour')) {
            throw new OtpException('Batas pengiriman kode tercapai. Coba lagi dalam 1 jam atau hubungi Pengurus RT.');
        }

        $code = $this->generateCode();

        $otp = DB::transaction(function () use ($user, $purpose, $code, $ip) {
            // Batalkan OTP lama yang belum terpakai, hanya satu OTP aktif per tujuan.
            $user->accountOtps()
                ->where('purpose', $purpose->value)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            return $user->accountOtps()->create([
                'purpose'    => $purpose,
                'code_hash'  => Hash::make($code),
                'sent_to'    => $user->phone,
                'expires_at' => now()->addMinutes((int) config('sira.otp.ttl_minutes')),
                'ip_address' => $ip,
            ]);
        });

        try {
            $this->gateway->send($user->phone, $this->buildMessage($code));
        } catch (WhatsAppException $e) {
            report($e);
            $otp->delete(); // pengiriman gagal tidak dihitung sebagai OTP terkirim

            throw new OtpException('Kode OTP gagal dikirim ke WhatsApp. Silakan coba lagi beberapa saat lagi.', 0, $e);
        }

        return $otp;
    }

    /**
     * Cocokkan kode input dengan OTP aktif terbaru.
     *
     * @throws OtpException
     */
    public function verify(User $user, OtpPurpose $purpose, string $code): AccountOtp
    {
        $otp = $user->accountOtps()
            ->where('purpose', $purpose->value)
            ->usable()
            ->latest('id')
            ->first();

        if (! $otp) {
            throw new OtpException('Kode OTP tidak berlaku atau sudah kedaluwarsa. Silakan minta kode baru.');
        }

        $maxAttempts = (int) config('sira.otp.max_attempts');

        if ($otp->attempts >= $maxAttempts) {
            $this->consume($otp);
            throw new OtpException('Terlalu banyak salah memasukkan kode. Silakan minta kode baru.');
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');
            $left = $maxAttempts - $otp->attempts;

            if ($left <= 0) {
                $this->consume($otp);
                throw new OtpException('Terlalu banyak salah memasukkan kode. Silakan minta kode baru.');
            }

            throw new OtpException("Kode OTP salah. Sisa percobaan: {$left}.");
        }

        $otp->update(['verified_at' => now()]);

        return $otp;
    }

    /** OTP yang sudah valid dan masih dalam jendela waktu untuk membuat password. */
    public function findVerified(User $user, OtpPurpose $purpose, int $otpId): ?AccountOtp
    {
        return $user->accountOtps()
            ->whereKey($otpId)
            ->where('purpose', $purpose->value)
            ->whereNotNull('verified_at')
            ->whereNull('consumed_at')
            ->where('verified_at', '>=', now()->subMinutes((int) config('sira.otp.verified_window_minutes')))
            ->first();
    }

    public function consume(AccountOtp $otp): void
    {
        $otp->update(['consumed_at' => now()]);
    }

    /** Sisa detik sebelum boleh meminta OTP baru (0 = boleh). */
    public function cooldownRemaining(User $user, OtpPurpose $purpose): int
    {
        $last = $user->accountOtps()
            ->where('purpose', $purpose->value)
            ->latest('id')
            ->first(['id', 'created_at']);

        if (! $last) {
            return 0;
        }

        $availableAt = $last->created_at->copy()->addSeconds((int) config('sira.otp.resend_cooldown'));

        return $availableAt->isFuture() ? (int) ceil(now()->diffInSeconds($availableAt)) : 0;
    }

    private function generateCode(): string
    {
        $length = (int) config('sira.otp.length');

        return str_pad((string) random_int(0, (10 ** $length) - 1), $length, '0', STR_PAD_LEFT);
    }

    private function buildMessage(string $code): string
    {
        $ttl = (int) config('sira.otp.ttl_minutes');

        return "*SIRA RT/RW*\n\n"
            ."Kode verifikasi Anda: *{$code}*\n"
            ."Berlaku {$ttl} menit.\n\n"
            .'JANGAN bagikan kode ini kepada siapa pun, termasuk pengurus RT.';
    }
}