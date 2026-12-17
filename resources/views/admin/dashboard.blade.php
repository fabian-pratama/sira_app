@use('App\Support\Rupiah')

<x-layouts.app title="Dashboard Pengurus RT">
    @php
        $dues      = $stats['dues'];
        $residents = $stats['residents'];
        $maxBilled = max(1, (int) $stats['trend']->max('billed'));
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Dashboard Pengurus RT</h1>
        <p class="text-sm text-slate-600">
            Selamat datang, {{ auth()->user()->name }}. Ringkasan per {{ now()->translatedFormat('d F Y') }}.
        </p>
    </div>

    {{-- Kartu statistik --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card label="Total Warga" :value="$residents['total']"
                     :hint="$residents['active'].' aktif · '.$residents['unclaimed'].' belum diklaim'"
                     :href="route('admin.residents.index')" />

        <x-stat-card label="Surat Menunggu" :value="$stats['letters_pending']"
                     hint="Perlu ditinjau"
                     :href="route('admin.letters.index', ['status' => 'pending'])" />

        <x-stat-card label="Pengaduan Belum Selesai" :value="$stats['complaints_open']"
                     :hint="$stats['complaints_pending'].' belum ditangani'"
                     :href="route('admin.complaints.index')" />

        <x-stat-card :label="'Iuran '.$stats['period_label']" :value="Rupiah::format($dues['collected'])"
                     :hint="$dues['paid'].' dari '.$dues['total'].' warga lunas ('.$dues['rate'].'%)'"
                     :href="route('admin.dues.index', ['period' => $stats['period']])" />
    </div>

    <div class="mb-6 grid gap-6 lg:grid-cols-3">
        {{-- Grafik 6 periode --}}
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-sm font-semibold text-slate-900">Iuran 6 Periode Terakhir</h2>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span class="flex items-center gap-1"><span class="inline-block h-2.5 w-2.5 rounded-sm bg-emerald-500"></span> Terkumpul</span>
                    <span class="flex items-center gap-1"><span class="inline-block h-2.5 w-2.5 rounded-sm bg-slate-300"></span> Belum terbayar</span>
                </div>
            </div>

            <div class="flex h-44 items-end gap-3">
                @foreach ($stats['trend'] as $point)
                    @php
                        $height = $point['billed'] > 0 ? max(4, (int) round($point['billed'] / $maxBilled * 100)) : 2;
                        $fill   = $point['billed'] > 0 ? (int) round($point['collected'] / $point['billed'] * 100) : 0;
                    @endphp
                    <div class="flex h-full flex-1 flex-col justify-end"
                         title="{{ $point['label'] }}: terkumpul {{ Rupiah::format($point['collected']) }} dari {{ Rupiah::format($point['billed']) }}">
                        <div class="flex w-full flex-col justify-end overflow-hidden rounded-t bg-slate-200" style="height: {{ $height }}%">
                            <div class="w-full bg-emerald-500" style="height: {{ $fill }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-2 flex gap-3">
                @foreach ($stats['trend'] as $point)
                    <div class="flex-1 text-center">
                        <p class="text-xs font-medium text-slate-600">{{ $point['label'] }}</p>
                        <p class="text-[10px] text-slate-400">{{ $point['billed'] > 0 ? Rupiah::format($point['collected']) : '—' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Total kas --}}
        <div class="space-y-4">
            <x-stat-card label="Total Pemasukan Iuran" :value="Rupiah::format($stats['income_total'])" hint="Seluruh iuran berstatus lunas" />
            <x-stat-card label="Total Tunggakan" :value="Rupiah::format($stats['outstanding_total'])" hint="Seluruh iuran yang belum lunas" />

            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Kelengkapan {{ $stats['period_label'] }}</p>
                <div class="mt-3 h-2 overflow-hidden rounded-full bg-slate-200">
                    <div class="h-full rounded-full bg-emerald-500" style="width: {{ $dues['rate'] }}%"></div>
                </div>
                <p class="mt-2 text-xs text-slate-500">{{ $dues['rate'] }}% warga sudah melunasi</p>
            </div>
        </div>
    </div>

    {{-- Daftar terbaru --}}
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Surat Menunggu Persetujuan</h2>
                <a href="{{ route('admin.letters.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100 text-sm">
                @forelse ($stats['recent_letters'] as $letter)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $letter->user->name }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $letter->letter_type->label() }} · {{ $letter->created_at->diffForHumans() }}</p>
                        </div>
                        <a href="{{ route('admin.letters.show', $letter) }}" class="shrink-0 text-xs font-medium text-emerald-700 hover:underline">Tinjau</a>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Tidak ada surat yang menunggu.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-slate-900">Pengaduan Belum Selesai</h2>
                <a href="{{ route('admin.complaints.index') }}" class="text-xs font-medium text-emerald-700 hover:underline">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100 text-sm">
                @forelse ($stats['recent_complaints'] as $complaint)
                    <li class="flex items-center justify-between gap-3 py-2.5">
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">{{ $complaint->title }}</p>
                            <p class="truncate text-xs text-slate-500">{{ $complaint->user->name }} · {{ $complaint->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            <x-badge :color="$complaint->status->color()">{{ $complaint->status->label() }}</x-badge>
                            <a href="{{ route('admin.complaints.show', $complaint) }}" class="text-xs font-medium text-emerald-700 hover:underline">Periksa</a>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-slate-500">Semua pengaduan sudah selesai.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-layouts.app>