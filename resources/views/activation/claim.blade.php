<x-layouts.guest title="Aktivasi Akun">
    <h1 class="text-xl font-semibold text-slate-900">Aktivasi Akun Warga</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">
        Data Anda sudah didaftarkan oleh Pengurus RT. Masukkan NIK dan nomor WhatsApp yang terdaftar
        untuk menerima kode verifikasi (OTP).
    </p>

    <form method="POST" action="{{ route('activation.store') }}" class="space-y-4">
        @csrf

        <x-field name="nik" label="NIK" inputmode="numeric" maxlength="16" autocomplete="off"
                 placeholder="16 digit NIK" required autofocus />

        <x-field name="phone" label="Nomor WhatsApp" type="tel" inputmode="tel" autocomplete="tel"
                 placeholder="08xxxxxxxxxx" help="Gunakan nomor yang didaftarkan ke Pengurus RT." required />

        <x-button>Kirim Kode OTP</x-button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Sudah punya kata sandi?
        <a href="{{ route('login') }}" class="font-medium text-emerald-700 hover:underline">Masuk</a>
    </p>
</x-layouts.guest>