@use('App\Enums\DueStatus')
@use('App\Support\Rupiah')

<x-layouts.app title="Iuran Bulanan">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Iuran Bulanan</h1>
            <p class="text-sm text-slate-600">Periode <strong>{{ $periodLabel }}</strong></p>
        </div>
        <a href="{{ route('admin.dues.create', ['period' => $period]) }}"
           class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
            + Tagihan Manual
        </a>
    </div>

    {{-- Ringkasan periode --}}
    <div class="mb-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-stat-card label="Tagihan" :value="$summary['total']" :hint="Rupiah::format($summary['billed']).' total'" />
        <x-stat-card label="Sudah Lunas" :value="$summary['paid'].' / '.$summary['total']" :hint="$summary['rate'].'% warga lunas'" />
        <x-stat-card label="Terkumpul" :value="Rupiah::format($summary['collected'])" />
        <x-stat-card label="Belum Terbayar" :value="Rupiah::format($summary['outstanding'])" :hint="$summary['unpaid'].' tagihan'" />
    </div>

    <div class="mb-6 h-2 overflow-hidden rounded-full bg-slate-200">
        <div class="h-full rounded-full bg-emerald-500" style="width: {{ $summary['rate'] }}%"></div>
    </div>

    {{-- Buat tagihan massal --}}
    <details class="mb-6 rounded-xl bg-white shadow-sm ring-1 ring-slate-200" @if ($missing > 0) open @endif>
        <summary class="cursor-pointer px-5 py-4 text-sm font-semibold text-slate-900">
            Buat tagihan bulanan untuk semua warga
            @if ($missing > 0)
                <span class="ml-2 font-normal text-amber-700">
                    ({{ $missing }} warga aktif belum punya tagihan {{ $periodLabel }})
                </span>
            @endif
        </summary>

        <form method="POST" action="{{ route('admin.dues.generate') }}"
              class="grid gap-4 border-t border-slate-100 p-5 sm:grid-cols-3 sm:items-start">
            @csrf
            <x-field name="month_year" label="Periode" type="month" :value="$period" required />
            <x-field name="amount" label="Nominal per warga (Rp)" inputmode="numeric" :value="$defaultAmount" required />
            <div class="sm:pt-6">
                <x-button :full="false">Buat Tagihan</x-button>
            </div>
        </form>

        <p class="px-5 pb-4 text-xs text-slate-500">
            Tagihan dibuat untuk warga yang tidak berstatus nonaktif. Warga yang sudah punya tagihan pada periode itu
            dilewati, sehingga aman dijalankan berulang (misalnya setelah ada warga baru).
        </p>
    </details>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.dues.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="month" name="period" value="{{ $period }}"
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama warga"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua status</option>
            @foreach (DueStatus::cases() as $option)
                <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
            @endforeach
        </select>

        <x-button :full="false">Tampilkan</x-button>
    </form>

    {{-- Tabel --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Warga</th>
                    <th class="px-4 py-3">Nominal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal Bayar</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($dues as $due)
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-medium text-slate-900">{{ $due->user->name }}</p>
                            <p class="max-w-xs truncate text-xs text-slate-500">{{ $due->user->address }}</p>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ Rupiah::format($due->amount) }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$due->status->color()">{{ $due->status->label() }}</x-badge>
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                            {{ $due->payment_date?->translatedFormat('d M Y') ?? '—' }}
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                @if ($due->status === DueStatus::Unpaid)
                                    <form method="POST" action="{{ route('admin.dues.pay', $due) }}">
                                        @csrf
                                        <button type="submit" class="font-medium text-emerald-700 hover:underline">Tandai Lunas</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.dues.unpay', $due) }}"
                                          onsubmit="return confirm('Batalkan pelunasan iuran ini?')">
                                        @csrf
                                        <button type="submit" class="text-slate-600 hover:underline">Batalkan</button>
                                    </form>
                                @endif

                                <a href="{{ route('admin.dues.edit', $due) }}" class="text-slate-600 hover:underline">Edit</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">
                            Belum ada tagihan untuk periode ini. Gunakan <strong>Buat tagihan bulanan</strong> di atas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $dues->links() }}</div>
</x-layouts.app>