@use('App\Enums\ComplaintStatus')

<x-layouts.app title="Periksa Laporan">
    @php
        // Tombol aksi menyesuaikan status saat ini: [nilai status baru, label, gaya]
        $actions = match ($complaint->status) {
            ComplaintStatus::Pending  => [['process', 'Mulai Proses', 'primary'], ['resolved', 'Tandai Selesai', 'secondary']],
            ComplaintStatus::Process  => [['resolved', 'Tandai Selesai', 'primary'], ['pending', 'Kembalikan ke Menunggu', 'ghost']],
            ComplaintStatus::Resolved => [['process', 'Buka Kembali (Proses)', 'secondary']],
        };
    @endphp

    <a href="{{ route('admin.complaints.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke daftar</a>

    <div class="mb-6 mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-slate-900">{{ $complaint->title }}</h1>
        <x-badge :color="$complaint->status->color()">{{ $complaint->status->label() }}</x-badge>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-1 text-sm font-semibold text-slate-900">Deskripsi</h2>
                <p class="whitespace-pre-line text-sm text-slate-700">{{ $complaint->description }}</p>

                @if ($complaint->photo_url)
                    <h2 class="mb-2 mt-5 text-sm font-semibold text-slate-900">Foto Bukti</h2>
                    <a href="{{ $complaint->photo_url }}" target="_blank">
                        <img src="{{ $complaint->photo_url }}" alt="Foto bukti laporan"
                             class="max-h-[28rem] w-full rounded-lg object-contain ring-1 ring-slate-200">
                    </a>
                    <p class="mt-1 text-xs text-slate-500">Klik foto untuk membuka ukuran penuh.</p>
                @endif
            </div>
        </div>

        <div class="space-y-4">
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Pelapor</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Nama</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $complaint->user->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Alamat</dt>
                        <dd class="text-right text-slate-900">{{ $complaint->user->address }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">WhatsApp</dt>
                        <dd class="text-slate-900">{{ \App\Support\PhoneNumber::toLocal($complaint->user->phone) }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Dilaporkan</dt>
                        <dd class="text-right text-slate-900">{{ $complaint->created_at->translatedFormat('d M Y, H:i') }}</dd>
                    </div>
                    @if ($complaint->resolved_at)
                        <div class="flex justify-between gap-3">
                            <dt class="text-slate-500">Selesai</dt>
                            <dd class="text-right text-slate-900">{{ $complaint->resolved_at->translatedFormat('d M Y, H:i') }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="space-y-2 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-1 text-sm font-semibold text-slate-900">Perbarui Status</h2>

                @foreach ($actions as [$value, $label, $style])
                    <form method="POST" action="{{ route('admin.complaints.status', $complaint) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="{{ $value }}">
                        <button type="submit" class="{{ match ($style) {
                            'primary'   => 'w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700',
                            'secondary' => 'w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50',
                            default     => 'w-full rounded-lg px-4 py-2 text-sm text-slate-500 hover:bg-slate-50',
                        } }}">
                            {{ $label }}
                        </button>
                    </form>
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>