<x-layouts.app title="Data Warga">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Warga</h1>
            <p class="text-sm text-slate-600">Warga mengaktifkan akunnya sendiri lewat NIK + OTP WhatsApp.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.residents.import') }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                Import
            </a>
            <a href="{{ route('admin.residents.create') }}"
               class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                + Tambah Warga
            </a>
        </div>
    </div>

    {{-- Ringkasan --}}
    <div class="mb-6 grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ([
            ['Total Warga', $stats['total']],
            ['Sudah Aktif', $stats['active']],
            ['Belum Diklaim', $stats['unclaimed']],
            ['Nonaktif', $stats['inactive']],
        ] as [$label, $value])
            <div class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-slate-200">
                <p class="text-xs text-slate-500">{{ $label }}</p>
                <p class="mt-1 text-2xl font-bold text-slate-900">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    {{-- Pencarian & filter --}}
    <form method="GET" action="{{ route('admin.residents.index') }}" class="mb-4 flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, NIK, nomor WA, atau alamat"
               class="min-w-0 flex-1 rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">

        <select name="status"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
            <option value="">Semua status</option>
            @foreach (\App\Enums\AccountStatus::cases() as $option)
                <option value="{{ $option->value }}" @selected($status === $option)>{{ $option->label() }}</option>
            @endforeach
        </select>

        <x-button :full="false">Cari</x-button>

        @if ($search !== '' || $status)
            <a href="{{ route('admin.residents.index') }}"
               class="rounded-lg px-3 py-2 text-sm text-slate-600 hover:underline">Reset</a>
        @endif
    </form>

    {{-- Tabel --}}
    <div class="overflow-x-auto rounded-xl bg-white shadow-sm ring-1 ring-slate-200">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">NIK</th>
                    <th class="px-4 py-3">WhatsApp</th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($residents as $resident)
                    @php $accountStatus = \App\Enums\AccountStatus::of($resident); @endphp
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $resident->name }}</td>
                        <td class="px-4 py-3 font-mono text-slate-600">{{ \App\Support\NikMasker::mask($resident->nik) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ \App\Support\PhoneNumber::toLocal($resident->phone) }}</td>
                        <td class="max-w-xs truncate px-4 py-3 text-slate-600">{{ $resident->address }}</td>
                        <td class="px-4 py-3">
                            <x-badge :color="$accountStatus->color()">{{ $accountStatus->label() }}</x-badge>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.residents.edit', $resident) }}"
                                   class="font-medium text-emerald-700 hover:underline">Edit</a>

                                <form method="POST" action="{{ route('admin.residents.toggle', $resident) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-slate-600 hover:underline">
                                        {{ $resident->is_verified ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                            Tidak ada data warga yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $residents->links() }}</div>
</x-layouts.app>