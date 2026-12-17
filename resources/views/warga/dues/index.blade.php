@use('App\Enums\DueStatus')
@use('App\Support\Period')
@use('App\Support\Rupiah')

<x-layouts.app title="Iuran">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Iuran Bulanan</h1>
        <p class="text-sm text-slate-600">Pantau tagihan dan riwayat pembayaran iuran Anda.</p>
    </div>

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Bulan Ini · {{ $periodLabel }}</p>
            @if ($currentDue)
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ Rupiah::format($currentDue->amount) }}</p>
                <div class="mt-2"><x-badge :color="$currentDue->status->color()">{{ $currentDue->status->label() }}</x-badge></div>
            @else
                <p class="mt-2 text-sm text-slate-500">Belum ada tagihan untuk bulan ini.</p>
            @endif
        </div>

        <x-stat-card label="Belum Dibayar" :value="Rupiah::format($unpaidTotal)" :hint="$unpaidCount.' tagihan'" />
        <x-stat-card label="Dibayar Tahun Ini" :value="Rupiah::format($paidThisYear)" />
    </div>

    @if ($unpaidCount > 0)
        <div class="mb-6 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200">
            Anda memiliki {{ $unpaidCount }} tagihan yang belum lunas. Pembayaran dicatat oleh Pengurus RT,
            silakan hubungi pengurus untuk menyetor iuran.
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Nominal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Tanggal Bayar</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($dues as $due)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ Period::label($due->month_year) }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ Rupiah::format($due->amount) }}</td>
                        <td class="px-4 py-3"><x-badge :color="$due->status->color()">{{ $due->status->label() }}</x-badge></td>
                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ $due->payment_date?->translatedFormat('d M Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada riwayat iuran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $dues->links() }}</div>
</x-layouts.app>