<x-layouts.app title="Buat Laporan">
    <a href="{{ route('warga.complaints.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Buat Laporan Pengaduan</h1>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form method="POST" action="{{ route('warga.complaints.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <x-field name="title" label="Judul Laporan" maxlength="150" required
                     placeholder="Contoh: Lampu jalan mati di Gang Melati" />

            <x-textarea name="description" label="Deskripsi Kejadian" rows="5" required
                        help="Ceritakan lokasi, sejak kapan, dan dampaknya." />

            <div>
                <label for="photo" class="mb-1 block text-sm font-medium text-slate-700">Foto Bukti Lokasi</label>
                <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" required
                       class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-700 hover:file:bg-emerald-100">
                <p class="mt-1 text-xs text-slate-500">
                    Format JPG, PNG, atau WebP. Maksimal {{ round(config('sira.complaints.max_photo_kb') / 1024) }} MB.
                    Foto hanya dapat dilihat oleh Anda dan Pengurus RT.
                </p>
                @error('photo')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <img id="photo-preview" alt="Pratinjau foto"
                     class="mt-3 hidden max-h-64 rounded-lg ring-1 ring-slate-200">
            </div>

            <div class="flex items-center gap-3 pt-2">
                <x-button :full="false">Kirim Laporan</x-button>
                <a href="{{ route('warga.complaints.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>

    <script>
        (function () {
            const input = document.getElementById('photo');
            const preview = document.getElementById('photo-preview');
            const maxKb = {{ (int) config('sira.complaints.max_photo_kb') }};

            input.addEventListener('change', function () {
                const file = input.files[0];

                if (!file) {
                    preview.classList.add('hidden');
                    return;
                }

                if (file.size > maxKb * 1024) {
                    alert('Ukuran foto maksimal ' + Math.round(maxKb / 1024) + ' MB. Pilih foto yang lebih kecil.');
                    input.value = '';
                    preview.classList.add('hidden');
                    return;
                }

                preview.src = URL.createObjectURL(file);
                preview.classList.remove('hidden');
            });
        })();
    </script>
</x-layouts.app>