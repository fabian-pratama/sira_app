<x-layouts.guest title="Masuk">
    <h1 class="text-xl font-semibold text-slate-900">Masuk ke SIRA</h1>
    <p class="mb-6 mt-1 text-sm text-slate-600">Gunakan NIK atau email beserta kata sandi Anda.</p>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
        @csrf

        <x-field name="login" label="NIK atau Email" autocomplete="username" required autofocus />
        <x-field name="password" label="Kata Sandi" type="password" autocomplete="current-password" required />

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember" value="1"
                   class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
            Ingat saya di perangkat ini
        </label>

        <x-button>Masuk</x-button>
    </form>

    <div class="mt-6 border-t border-slate-200 pt-4 text-center text-sm text-slate-600">
        Warga yang belum punya kata sandi?
        <a href="{{ route('activation.create') }}" class="font-medium text-emerald-700 hover:underline">Aktivasi akun</a>
    </div>
</x-layouts.guest>