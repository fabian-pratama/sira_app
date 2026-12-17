<x-layouts.app title="Import Data Warga">
    <a href="{{ route('admin.residents.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke Data Warga</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Import Data Warga</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <form method="POST" action="{{ route('admin.residents.import.store') }}"
                      enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="file" class="mb-1 block text-sm font-medium text-slate-700">File data warga</label>
                        <input id="file" name="file" type="file" accept=".xlsx,.xls,.csv" required
                               class="block w-full text-sm text-slate-700 file:mr-4 file:rounded-lg file:border-0 file:bg-emerald-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-emerald-700 hover:file:bg-emerald-100">
                        @error('file')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <x-button :full="false">Import Sekarang</x-button>
                </form>
            </div>

            {{-- Laporan hasil import --}}
            @if ($report = session('import_report'))
                <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="mb-3 text-base font-semibold text-slate-900">Hasil Import Terakhir</h2>
                    <div class="mb-4 flex gap-3 text-sm">
                        <x-badge color="green">{{ $report['created'] }} berhasil</x-badge>
                        <x-badge :color="$report['skipped'] > 0 ? 'red' : 'slate'">{{ $report['skipped'] }} dilewati</x-badge>
                    </div>

                    @if ($report['errors'])
                        <p class="mb-2 text-sm text-slate-600">Perbaiki data berikut lalu import ulang (baris yang sudah berhasil tidak perlu dikirim lagi):</p>
                        <div class="overflow-x-auto rounded-lg ring-1 ring-slate-200">
                            <table class="min-w-full divide-y divide-slate-200 text-sm">
                                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <tr>
                                        <th class="px-3 py-2">Data ke-</th>
                                        <th class="px-3 py-2">NIK</th>
                                        <th class="px-3 py-2">Nama</th>
                                        <th class="px-3 py-2">Masalah</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($report['errors'] as $error)
                                        <tr class="align-top">
                                            <td class="px-3 py-2">{{ $error['no'] }}</td>
                                            <td class="px-3 py-2 font-mono">{{ $error['nik'] }}</td>
                                            <td class="px-3 py-2">{{ $error['name'] }}</td>
                                            <td class="px-3 py-2 text-red-700">{{ implode(' ', $error['messages']) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-2 text-sm font-semibold text-slate-900">Panduan</h2>
                <ol class="list-decimal space-y-2 pl-5 text-sm text-slate-600">
                    <li>Unduh template, lalu isi data warga mulai baris ke-2.</li>
                    <li>Kolom wajib: <code>nik</code>, <code>nama</code>, <code>no_wa</code>, <code>alamat</code>. Kolom <code>email</code> opsional.</li>
                    <li>Pada template, kolom NIK dan No. WA sudah berformat <strong>Teks</strong>. Jangan diubah, agar NIK tidak berubah menjadi 3,372E+15.</li>
                    <li>Maksimal {{ $maxRows }} baris dan 2 MB per file.</li>
                    <li>Semua warga baru berstatus <strong>Belum Diklaim</strong>.</li>
                </ol>

                <a href="{{ route('admin.residents.import.template') }}"
                   class="mt-4 inline-block rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Unduh Template (.xlsx)
                </a>
            </div>

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-2 text-sm font-semibold text-slate-900">Contoh isi</h2>
                <div class="overflow-x-auto text-xs">
                    <table class="min-w-full text-left">
                        <thead class="text-slate-500">
                            <tr><th class="pr-3">nik</th><th class="pr-3">nama</th><th class="pr-3">no_wa</th><th class="pr-3">alamat</th></tr>
                        </thead>
                        <tbody class="text-slate-700">
                            <tr>
                                <td class="pr-3">3372000000000010</td>
                                <td class="pr-3">Rina Wulandari</td>
                                <td class="pr-3">081200000010</td>
                                <td class="pr-3">Jl. Melati No. 10</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>