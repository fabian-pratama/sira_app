<x-layouts.guest title="Konfirmasi Data">
    <h1 class="text-xl font-semibold text-slate-900">Konfirmasi Data Anda</h1>
    <p class="mb-5 mt-1 text-sm text-slate-600">
        Pastikan data berikut benar milik Anda, lalu buat kata sandi untuk mengaktifkan akun.
    </p>

    <dl class="mb-6 divide-y divide-slate-200 rounded-lg bg-slate-50 px-4 text-sm ring-1 ring-slate-200">
        <div class="flex justify-between gap-4 py-2.5">
            <dt class="text-slate-500">Nama</dt>
            <dd class="text-right font-medium text-slate-900">{{ $resident->name }}</dd>
        </div>
        <div class="flex justify-between gap-4 py-2.5">
            <dt class="text-slate-500">NIK</dt>
            <dd class="font-mono text-slate-900">{{ $maskedNik }}</dd>
        </div>
        <div class="flex justify-between gap-4 py-2.5">
            <dt class="text-slate-500">Alamat</dt>
            <dd class="text-right text-slate-900">{{ $resident->address }}</dd>
        </div>
        <div class="flex justify-between gap-4 py-2.5">
            <dt class="text-slate-500">WhatsApp</dt>
            <dd class="text-slate-900">{{ $localPhone }}</dd>
        </div>
    </dl>

    <form method="POST" action="{{ route('activation.activate') }}" class="space-y-4">
        @csrf

        <x-field name="password" label="Kata Sandi Baru" type="password" autocomplete="new-password"
                 help="Minimal 8 karakter, kombinasi huruf dan angka." required autofocus />

        <x-field name="password_confirmation" label="Ulangi Kata Sandi" type="password"
                 autocomplete="new-password" required />

        <x-button>Aktifkan Akun</x-button>
    </form>

    <form method="POST" action="{{ route('activation.cancel') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm text-slate-500 hover:underline">
            Ini bukan data saya
        </button>
    </form>
</x-layouts.guest>