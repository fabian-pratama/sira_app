<x-layouts.app title="Pengaduan">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengaduan Saya</h1>
            <p class="text-sm text-slate-600">Laporkan masalah lingkungan beserta foto buktinya, lalu pantau penanganannya.</p>
        </div>
        <a href="{{ route('warga.complaints.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            + Buat Laporan
        </a>
    </div>

    @if ($complaints->isEmpty())
        <div class="rounded-xl bg-white px-6 py-12 text-center text-slate-500 shadow-sm ring-1 ring-slate-200">
            Belum ada laporan. Klik <strong>Buat Laporan</strong> untuk melaporkan masalah di lingkungan Anda.
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($complaints as $complaint)
                <a href="{{ route('warga.complaints.show', $complaint) }}"
                   class="block rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:ring-emerald-400">
                    <div class="mb-2 flex items-start justify-between gap-3">
                        <h2 class="font-semibold text-slate-900">{{ \Illuminate\Support\Str::limit($complaint->title, 50) }}</h2>
                        <x-badge :color="$complaint->status->color()">{{ $complaint->status->label() }}</x-badge>
                    </div>
                    <p class="text-sm text-slate-600">{{ \Illuminate\Support\Str::limit($complaint->description, 100) }}</p>
                    <div class="mt-3 flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $complaint->created_at->translatedFormat('d M Y') }}</span>
                        @if ($complaint->photo)
                            <span>Foto terlampir</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-6">{{ $complaints->links() }}</div>
    @endif
</x-layouts.app>