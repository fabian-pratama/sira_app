@use('App\Enums\ComplaintStatus')

<x-layouts.app title="Detail Laporan">
    @php
        $reached = [
            true,
            in_array($complaint->status, [ComplaintStatus::Process, ComplaintStatus::Resolved], true),
            $complaint->status === ComplaintStatus::Resolved,
        ];
        $labels = ['Dilaporkan', 'Diproses', 'Selesai'];
    @endphp

    <a href="{{ route('warga.complaints.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke daftar</a>

    <div class="mb-6 mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-slate-900">{{ $complaint->title }}</h1>
        <x-badge :color="$complaint->status->color()">{{ $complaint->status->label() }}</x-badge>
    </div>

    <div class="max-w-2xl space-y-4">
        {{-- Progres penanganan --}}
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <ol class="flex flex-wrap items-center gap-2 text-sm">
                @foreach ($labels as $i => $label)
                    <li class="flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full text-xs font-semibold {{ $reached[$i] ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                            {{ $reached[$i] ? '✓' : $i + 1 }}
                        </span>
                        <span class="{{ $reached[$i] ? 'font-medium text-slate-900' : 'text-slate-400' }}">{{ $label }}</span>
                    </li>
                    @if (! $loop->last)
                        <li class="h-px w-6 bg-slate-300"></li>
                    @endif
                @endforeach
            </ol>
        </div>

        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex justify-between gap-4 py-2.5">
                    <dt class="text-slate-500">Dilaporkan</dt>
                    <dd class="text-right text-slate-900">{{ $complaint->created_at->translatedFormat('d F Y, H:i') }}</dd>
                </div>
                @if ($complaint->resolved_at)
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Selesai</dt>
                        <dd class="text-right text-slate-900">{{ $complaint->resolved_at->translatedFormat('d F Y, H:i') }}</dd>
                    </div>
                @endif
            </dl>

            <h2 class="mb-1 mt-4 text-sm font-semibold text-slate-900">Deskripsi</h2>
            <p class="whitespace-pre-line text-sm text-slate-700">{{ $complaint->description }}</p>

            @if ($complaint->photo_url)
                <h2 class="mb-2 mt-5 text-sm font-semibold text-slate-900">Foto Bukti</h2>
                <img src="{{ $complaint->photo_url }}" alt="Foto bukti laporan"
                     class="max-h-96 w-full rounded-lg object-contain ring-1 ring-slate-200">
            @endif
        </div>
    </div>
</x-layouts.app>