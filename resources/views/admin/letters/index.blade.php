<x-layouts.app title="Surat Pengantar">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Pengajuan Surat Pengantar</h1>
        <p class="text-sm text-slate-600">Tinjau pengajuan warga, setujui atau tolak, lalu cetak suratnya.</p>
    </div>

    <div class="mb-6 grid grid-cols-3 gap-4">
        @foreach ([['Menunggu', $counts['pending']], ['Disetujui', $counts['approved']], ['Ditolak', $counts['rejected']]] as [$label, $value])
            <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.letters.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, NIK, atau nomor surat"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua status</option>
            @foreach (\App\Enums\LetterStatus::cases() as $option)
                <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
            @endforeach
        </select>

        <x-button :full="false">Cari</x-button>

        @if ($search !== '' || $status)
            <a href="{{ route('admin.letters.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:underline">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Diajukan</th>
                    <th class="px-4 py-3">Pemohon</th>
                    <th class="px-4 py-3">Jenis</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">No. Surat</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($letters as $letter)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $letter->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-900">{{ $letter->user->name }}</p>
                            <p class="font-mono text-xs text-slate-500">{{ \App\Support\NikMasker::mask($letter->user->nik) }}</p>
                        </td>
                        <td class="px-4 py-3 text-slate-700">{{ $letter->letter_type->label() }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$letter->status->color()">{{ $letter->status->label() }}</x-badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-slate-600">{{ $letter->letter_number ?? '—' }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.letters.show', $letter) }}" class="font-medium text-emerald-700 hover:underline">
                                {{ $letter->status === \App\Enums\LetterStatus::Pending ? 'Tinjau' : 'Detail' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada pengajuan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $letters->links() }}</div>
</x-layouts.app>