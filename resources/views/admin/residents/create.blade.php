<x-layouts.app title="Tambah Warga">
    <a href="{{ route('admin.residents.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke Data Warga</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Tambah Warga</h1>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <p class="mb-5 rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600 ring-1 ring-slate-200">
            Warga baru tidak memiliki kata sandi. Mereka mengaktifkan akun sendiri lewat halaman
            <strong>Aktivasi Akun</strong> memakai NIK dan nomor WhatsApp ini.
        </p>

        <form method="POST" action="{{ route('admin.residents.store') }}" class="space-y-4">
            @csrf
            @include('admin.residents._form', ['resident' => null])

            <div class="flex items-center gap-3 pt-2">
                <x-button :full="false">Simpan</x-button>
                <a href="{{ route('admin.residents.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>