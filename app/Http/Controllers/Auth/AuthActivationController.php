<?php

namespace App\Http\Controllers\Auth;

use App\Enums\OtpPurpose;
use App\Exceptions\OtpException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ClaimRequest;
use App\Http\Requests\Auth\SetPasswordRequest;
use App\Http\Requests\Auth\VerifyOtpRequest;
use App\Models\AccountOtp;
use App\Models\User;
use App\Services\AccountActivationService;
use App\Services\WhatsAppOtpService;
use App\Support\NikMasker;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthActivationController extends Controller
{
    private const SESSION_USER = 'activation_user_id';
    private const SESSION_OTP  = 'activation_otp_id';

    public function __construct(
        private readonly AccountActivationService $activation,
        private readonly WhatsAppOtpService $otp,
    ) {
    }

    /** Langkah 1: form NIK + nomor WhatsApp */
    public function create(): View
    {
        return view('activation.claim');
    }

    /** Langkah 1 (proses): cek kecocokan data, lalu kirim OTP */
    public function store(ClaimRequest $request): RedirectResponse
    {
        $user = $this->activation->attemptClaim(
            $request->validated('nik'),
            $request->validated('phone'),
            $request->ip(),
        );

        // Bila OTP sebelumnya baru saja dikirim, jangan kirim lagi: langsung ke halaman OTP.
        if ($this->otp->cooldownRemaining($user, OtpPurpose::Claim) === 0) {
            try {
                $this->otp->issue($user, OtpPurpose::Claim, $request->ip());
            } catch (OtpException $e) {
                throw ValidationException::withMessages(['nik' => $e->getMessage()]);
            }
        }

        $request->session()->put(self::SESSION_USER, $user->id);
        $request->session()->forget(self::SESSION_OTP);

        return redirect()->route('activation.otp')
            ->with('status', 'Kode OTP dikirim ke WhatsApp '.PhoneNumber::mask($user->phone).'.');
    }

    /** Langkah 2: form input OTP */
    public function showOtp(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->backToStart();
        }

        return view('activation.otp', [
            'maskedPhone' => PhoneNumber::mask($user->phone),
            'cooldown'    => $this->otp->cooldownRemaining($user, OtpPurpose::Claim),
            'ttl'         => (int) config('sira.otp.ttl_minutes'),
        ]);
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->backToStart('Sesi aktivasi berakhir. Silakan mulai lagi.');
        }

        try {
            $this->otp->issue($user, OtpPurpose::Claim, $request->ip());
        } catch (OtpException $e) {
            return back()->withErrors(['otp' => $e->getMessage()]);
        }

        return redirect()->route('activation.otp')->with('status', 'Kode OTP baru sudah dikirim.');
    }

    /** Langkah 2 (proses): validasi OTP */
    public function verify(VerifyOtpRequest $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->backToStart('Sesi aktivasi berakhir. Silakan mulai lagi.');
        }

        try {
            $otp = $this->otp->verify($user, OtpPurpose::Claim, $request->validated('otp'));
        } catch (OtpException $e) {
            throw ValidationException::withMessages(['otp' => $e->getMessage()]);
        }

        $request->session()->put(self::SESSION_OTP, $otp->id);

        return redirect()->route('activation.confirm');
    }

    /** Langkah 3: konfirmasi identitas + form buat password */
    public function showConfirmation(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->backToStart();
        }

        if (! $this->verifiedOtp($request, $user)) {
            return redirect()->route('activation.otp')
                ->withErrors(['otp' => 'Verifikasi OTP diperlukan atau sudah kedaluwarsa. Silakan ulangi.']);
        }

        return view('activation.confirm', [
            'resident'    => $user,
            'maskedNik'   => NikMasker::mask($user->nik),
            'localPhone'  => PhoneNumber::toLocal($user->phone),
        ]);
    }

    /** Langkah 3 (proses): simpan password, aktifkan akun, login otomatis */
    public function activate(SetPasswordRequest $request): RedirectResponse
    {
        $user = $this->pendingUser($request);

        if (! $user) {
            return $this->backToStart('Sesi aktivasi berakhir. Silakan mulai lagi.');
        }

        $otp = $this->verifiedOtp($request, $user);

        if (! $otp) {
            return redirect()->route('activation.otp')
                ->withErrors(['otp' => 'Verifikasi OTP diperlukan atau sudah kedaluwarsa. Silakan ulangi.']);
        }

        DB::transaction(function () use ($user, $otp, $request) {
            $user->update([
                'password'   => $request->validated('password'), // di-hash otomatis oleh cast
                'claimed_at' => now(),
            ]);

            $this->otp->consume($otp);
        });

        $request->session()->forget([self::SESSION_USER, self::SESSION_OTP]);

        Auth::login($user);
        $request->session()->regenerate();
        $user->update(['last_login_at' => now()]);

        return redirect()->route('warga.dashboard')
            ->with('status', 'Akun berhasil diaktifkan. Selamat datang di SIRA!');
    }

    /** "Bukan saya" / mulai ulang */
    public function cancel(Request $request): RedirectResponse
    {
        $request->session()->forget([self::SESSION_USER, self::SESSION_OTP]);

        return redirect()->route('activation.create');
    }

    // ───────────── helper privat ─────────────

    /** Warga yang sedang proses aktivasi (dari session), null jika tidak valid. */
    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get(self::SESSION_USER);

        if (! $id) {
            return null;
        }

        $user = User::warga()->find($id);

        if (! $user || ! $user->is_verified || $user->isClaimed()) {
            $request->session()->forget([self::SESSION_USER, self::SESSION_OTP]);

            return null;
        }

        return $user;
    }

    private function verifiedOtp(Request $request, User $user): ?AccountOtp
    {
        $otpId = (int) $request->session()->get(self::SESSION_OTP);

        return $otpId ? $this->otp->findVerified($user, OtpPurpose::Claim, $otpId) : null;
    }

    private function backToStart(?string $message = null): RedirectResponse
    {
        $redirect = redirect()->route('activation.create');

        return $message ? $redirect->withErrors(['nik' => $message]) : $redirect;
    }
}