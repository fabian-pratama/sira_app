<x-layouts.app title="Tinjau Pengajuan">
    <a href="{{ route('admin.letters.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke daftar</a>

    <div class="mb-6 mt-2 flex flex-wrap items-center gap-3">
        <h1 class="text-2xl font-bold text-slate-900">{{ $letter->letter_type->label() }}</h1>
        <x-badge :color="$letter->status->color()">{{ $letter->status->label() }}</x-badge>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Data Pengajuan</h2>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Diajukan</dt>
                        <dd class="text-right text-slate-900">{{ $letter->created_at->translatedFormat('d F Y, H:i') }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Keperluan</dt>
                        <dd class="text-right text-slate-900">{{ $letter->purpose }}</dd>
                    </div>
                    @if ($letter->letter_number)
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-500">Nomor Surat</dt>
                            <dd class="font-mono text-slate-900">{{ $letter->letter_number }}</dd>
                        </div>
                    @endif
                    @if ($letter->processed_at)
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-500">Diproses oleh</dt>
                            <dd class="text-right text-slate-900">
                                {{ $letter->processor?->name ?? '—' }}, {{ $letter->processed_at->translatedFormat('d M Y H:i') }}
                            </dd>
                        </div>
                    @endif
                    @if ($letter->admin_note)
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-500">Alasan penolakan</dt>
                            <dd class="text-right text-red-700">{{ $letter->admin_note }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Profil Pemohon</h2>
                <dl class="divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Nama</dt>
                        <dd class="text-right font-medium text-slate-900">{{ $letter->user->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">NIK</dt>
                        <dd class="font-mono text-slate-900">{{ $letter->user->nik }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">Alamat</dt>
                        <dd class="text-right text-slate-900">{{ $letter->user->address }}</dd>
                    </div>
                    <div class="flex justify-between gap-4 py-2.5">
                        <dt class="text-slate-500">WhatsApp</dt>
                        <dd class="text-slate-900">{{ \App\Support\PhoneNumber::toLocal($letter->user->phone) }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="space-y-4">
            @if ($letter->status === \App\Enums\LetterStatus::Pending)
                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <h2 class="mb-2 text-sm font-semibold text-slate-900">Setujui</h2>
                    <p class="mb-3 text-xs text-slate-500">Nomor surat dibuat otomatis dan surat siap dicetak.</p>
                    <form method="POST" action="{{ route('admin.letters.approve', $letter) }}">
                        @csrf
                        <x-button>Setujui Pengajuan</x-button>
                    </form>
                </div>

                <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                    <h2 class="mb-2 text-sm font-semibold text-slate-900">Tolak</h2>
                    <form method="POST" action="{{ route('admin.letters.reject', $letter) }}" class="space-y-3">
                        @csrf
                        <x-textarea name="admin_note" label="Alasan penolakan" rows="3" required
                                    help="Warga akan melihat alasan ini." />
                        <button type="submit"
                                class="w-full rounded-lg border border-red-300 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            @elseif ($letter->isApproved())
                <div class="rounded-xl bg-emerald-50 p-5 ring-1 ring-emerald-200">
                    <h2 class="mb-3 text-sm font-semibold text-emerald-900">Surat Pengantar</h2>
                    <div class="flex flex-col gap-2">
                        <a href="{{ route('letters.pdf', $letter) }}" target="_blank"
                           class="rounded-lg bg-emerald-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-emerald-700">Lihat PDF</a>
                        <a href="{{ route('letters.pdf', ['letter' => $letter, 'download' => 1]) }}"
                           class="rounded-lg border border-emerald-300 bg-white px-4 py-2 text-center text-sm font-medium text-emerald-800 hover:bg-emerald-100">Unduh PDF</a>
                    </div>
                </div>
            @else
                <div class="rounded-xl bg-slate-50 p-5 text-sm text-slate-600 ring-1 ring-slate-200">
                    Pengajuan ini sudah ditolak dan tidak dapat diproses lagi. Warga dapat mengajukan ulang.
                </div>
            @endif
        </div>
    </div>
</x-layouts.app>