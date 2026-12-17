<x-layouts.guest title="Verifikasi OTP">
    <h1 class="text-xl font-semibold text-slate-900">Masukkan Kode OTP</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">
        Kode 6 digit telah dikirim ke WhatsApp <strong>{{ $maskedPhone }}</strong>.
        Kode berlaku {{ $ttl }} menit.
    </p>

    <form method="POST" action="{{ route('activation.verify') }}" class="space-y-4">
        @csrf

        <x-field name="otp" label="Kode OTP" inputmode="numeric" maxlength="6"
                 autocomplete="one-time-code" placeholder="••••••"
                 class="text-center text-2xl tracking-[0.5em]" required autofocus />

        <x-button>Verifikasi</x-button>
    </form>

    <div class="mt-5 flex items-center justify-between text-sm">
        <form method="POST" action="{{ route('activation.resend') }}">
            @csrf
            <button type="submit" id="resend-btn" data-seconds="{{ $cooldown }}"
                    class="font-medium text-emerald-700 hover:underline disabled:cursor-not-allowed disabled:text-slate-400 disabled:no-underline">
                Kirim ulang kode
            </button>
        </form>

        <form method="POST" action="{{ route('activation.cancel') }}">
            @csrf
            <button type="submit" class="text-slate-500 hover:underline">Ganti data</button>
        </form>
    </div>

    <script>
        (function () {
            const btn = document.getElementById('resend-btn');
            const label = 'Kirim ulang kode';
            let left = parseInt(btn.dataset.seconds, 10) || 0;

            function tick() {
                if (left > 0) {
                    btn.disabled = true;
                    btn.textContent = label + ' (' + left + ' dtk)';
                    left--;
                    setTimeout(tick, 1000);
                } else {
                    btn.disabled = false;
                    btn.textContent = label;
                }
            }
            tick();
        })();
    </script>
</x-layouts.guest>