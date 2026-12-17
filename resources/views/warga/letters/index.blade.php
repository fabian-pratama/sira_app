<x-layouts.app title="Surat Pengantar">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Surat Pengantar</h1>
            <p class="text-sm text-slate-600">Ajukan surat pengantar RT secara daring dan pantau statusnya.</p>
        </div>
        <a href="{{ route('warga.letters.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            + Ajukan Surat
        </a>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Diajukan</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Keperluan</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">No. Surat</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($letters as $letter)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $letter->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $letter->letter_type->label() }}</td>
                        <td class="max-w-xs px-4 py-3 text-slate-600">{{ \Illuminate\Support\Str::limit($letter->purpose, 50) }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$letter->status->color()">{{ $letter->status->label() }}</x-badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-600">{{ $letter->letter_number ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('warga.letters.show', $letter) }}" class="font-medium text-emerald-700 hover:underline">Detail</a>
                                @if ($letter->isApproved())
                                    <a href="{{ route('letters.pdf', $letter) }}" target="_blank" class="text-slate-600 hover:underline">PDF</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                            Belum ada pengajuan surat. Klik <strong>Ajukan Surat</strong> untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $letters->links() }}</div>
</x-layouts.app>