<x-layouts.app title="Pengaduan Warga">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Pengaduan Warga</h1>
        <p class="text-sm text-slate-600">Periksa laporan warga, lalu perbarui statusnya sesuai perkembangan di lapangan.</p>
    </div>

    <div class="mb-6 grid grid-cols-3 gap-4">
        @foreach ([['Menunggu', $counts['pending']], ['Diproses', $counts['process']], ['Selesai', $counts['resolved']]] as [$label, $value])
            <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <form method="GET" action="{{ route('admin.complaints.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul laporan atau nama pelapor"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua status</option>
            @foreach (\App\Enums\ComplaintStatus::cases() as $option)
                <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
            @endforeach
        </select>

        <x-button :full="false">Cari</x-button>

        @if ($search !== '' || $status)
            <a href="{{ route('admin.complaints.index') }}" class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:underline">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Dilaporkan</th>
                    <th class="px-4 py-3">Pelapor</th>
                    <th class="px-4 py-3">Judul</th>
                    <th class="px-4 py-3">Foto</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($complaints as $complaint)
                    <tr>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $complaint->created_at->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $complaint->user->name }}</td>
                        <td class="max-w-xs px-4 py-3 text-slate-700">{{ \Illuminate\Support\Str::limit($complaint->title, 60) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $complaint->photo ? 'Ada' : '—' }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$complaint->status->color()">{{ $complaint->status->label() }}</x-badge>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.complaints.show', $complaint) }}" class="font-medium text-emerald-700 hover:underline">Periksa</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">Tidak ada laporan yang cocok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
</x-layouts.app>