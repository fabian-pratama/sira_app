@use('App\Support\Rupiah')

<x-layouts.app title="Dashboard Warga">
    @php $due = $stats['current_due']; @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-sm text-slate-600">{{ auth()->user()->address }}</p>
    </div>

    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        {{-- Iuran bulan ini --}}
        <a href="{{ route('warga.dues.index') }}"
           class="col-span-2 block rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 transition hover:ring-emerald-400 lg:col-span-1">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Iuran {{ $stats['period_label'] }}</p>
            @if ($due)
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ Rupiah::format($due->amount) }}</p>
                <div class="mt-2"><x-badge :color="$due->status->color()">{{ $due->status->label() }}</x-badge></div>
            @else
                <p class="mt-2 text-sm text-slate-500">Belum ada tagihan bulan ini.</p>
            @endif
        </a>

        <x-stat-card label="Belum Dibayar" :value="Rupiah::format($stats['unpaid_total'])"
                     :hint="$stats['unpaid_count'].' tagihan'" :href="route('warga.dues.index')" />

        <x-stat-card label="Surat Menunggu" :value="$stats['letters_pending']"
                     hint="Menunggu persetujuan" :href="route('warga.letters.index')" />

        <x-stat-card label="Pengaduan Aktif" :value="$stats['complaints_open']"
                     hint="Belum selesai ditangani" :href="route('warga.complaints.index')" />
    </div>

    <div class="mb-6 flex flex-wrap gap-3">
        <a href="{{ route('warga.letters.create') }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Ajukan Surat Pengantar</a>
        <a href="{{ route('warga.complaints.create') }}"
           class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Buat Pengaduan</a>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Pengajuan Surat Terbaru</h2>
                <a href="{{ route('warga.letters.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100 text-sm">
                @forelse ($stats['recent_letters'] as $letter)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <a href="{{ route('warga.letters.show', $letter) }}" class="min-w-0 hover:underline">
                            <p class="truncate font-medium text-slate-900">{{ $letter->letter_type->label() }}</p>
                            <p class="text-xs text-slate-500">{{ $letter->created_at->translatedFormat('d M Y') }}</p>
                        </a>
                        <x-badge :color="$letter->status->color()">{{ $letter->status->label() }}</x-badge>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Belum ada pengajuan surat.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Pengaduan Terbaru</h2>
                <a href="{{ route('warga.complaints.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100 text-sm">
                @forelse ($stats['recent_complaints'] as $complaint)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <a href="{{ route('warga.complaints.show', $complaint) }}" class="min-w-0 hover:underline">
                            <p class="truncate font-medium text-slate-900">{{ $complaint->title }}</p>
                            <p class="text-xs text-slate-500">{{ $complaint->created_at->translatedFormat('d M Y') }}</p>
                        </a>
                        <x-badge :color="$complaint->status->color()">{{ $complaint->status->label() }}</x-badge>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Belum ada laporan.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-layouts.app>