<x-layouts.app title="Ajukan Surat">
    <a href="{{ route('warga.letters.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Ajukan Surat Pengantar</h1>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form method="POST" action="{{ route('warga.letters.store') }}" class="space-y-4">
            @csrf

            <x-select name="letter_type" label="Jenis Surat" required>
                <option value="">— Pilih jenis surat —</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('letter_type') === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </x-select>

            <x-textarea name="purpose" label="Keperluan / Alasan" rows="4" required
                        help="Jelaskan tujuan Anda, mis. perpanjangan KTP yang habis masa berlaku." />

            <p class="rounded-lg bg-slate-50 px-4 py-3 text-sm text-slate-600 ring-1 ring-slate-200">
                Identitas Anda (nama, NIK, alamat) diambil otomatis dari data yang didaftarkan Pengurus RT.
            </p>

            <div class="flex items-center gap-3 pt-2">
                <x-button :full="false">Kirim Pengajuan</x-button>
                <a href="{{ route('warga.letters.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>