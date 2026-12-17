<x-layouts.app title="Detail Pengajuan">
    <a href="{{ route('warga.letters.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke daftar</a>

    <div class="mb-6 mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-slate-900">{{ $letter->letter_type->label() }}</h1>
        <x-badge :color="$letter->status->color()">{{ $letter->status->label() }}</x-badge>
    </div>

    <div class="max-w-2xl space-y-4">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <dl class="divide-y divide-slate-100 text-sm">
                <div class="flex justify-between gap-4 py-2.5">
                    <dt class="text-slate-500">Diajukan</dt>
                    <dd class="text-right text-slate-900">{{ $letter->created_at->translatedFormat('d F Y, H:i') }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-2.5">
                    <dt class="text-slate-500">Keperluan</dt>
                    <dd class="text-right text-slate-900">{{ $letter->purpose }}</dd>
                </div>
                @if ($letter->processed_at)
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Diproses</dt>
                        <dd class="text-right text-slate-900">{{ $letter->processed_at->translatedFormat('d F Y, H:i') }}</dd>
                    </div>
                @endif
                @if ($letter->letter_number)
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Nomor Surat</dt>
                        <dd class="font-mono text-slate-900">{{ $letter->letter_number }}</dd>
                    </div>
                @endif
            </dl>
        </div>

        @if ($letter->isApproved())
            <div class="rounded-xl bg-emerald-50 p-5 ring-1 ring-emerald-200">
                <p class="mb-3 text-sm text-emerald-900">Pengajuan Anda disetujui. Surat pengantar siap dicetak.</p>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('letters.pdf', $letter) }}" target="_blank"
                       class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">Lihat PDF</a>
                    <a href="{{ route('letters.pdf', ['letter' => $letter, 'download' => 1]) }}"
                       class="rounded-lg border border-emerald-300 bg-white px-4 py-2 text-sm font-medium text-emerald-800 hover:bg-emerald-100">Unduh PDF</a>
                </div>
            </div>
        @elseif ($letter->status === \App\Enums\LetterStatus::Rejected)
            <div class="rounded-xl bg-red-50 p-5 ring-1 ring-red-200">
                <p class="text-sm font-semibold text-red-900">Pengajuan ditolak</p>
                <p class="mt-1 text-sm text-red-800">{{ $letter->admin_note }}</p>
                <a href="{{ route('warga.letters.create') }}" class="mt-3 inline-block text-sm font-medium text-red-900 hover:underline">
                    Ajukan ulang dengan perbaikan &rarr;
                </a>
            </div>
        @else
            <div class="rounded-xl bg-amber-50 p-5 text-sm text-amber-900 ring-1 ring-amber-200">
                Pengajuan sedang menunggu tinjauan Pengurus RT.
            </div>
        @endif
    </div>
</x-layouts.app>