<x-layouts.app title="Edit Warga">
    <a href="{{ route('admin.residents.index') }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke Data Warga</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Edit Data Warga</h1>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200 lg:col-span-2">
            <form method="POST" action="{{ route('admin.residents.update', $resident) }}" class="space-y-4">
                @csrf
                @method('PUT')
                @include('admin.residents._form', ['resident' => $resident])

                <div class="flex items-center gap-3 pt-2">
                    <x-button :full="false">Simpan Perubahan</x-button>
                    <a href="{{ route('admin.residents.index') }}" class="text-sm text-slate-600 hover:underline">Batal</a>
                </div>
            </form>
        </div>

        <div class="space-y-4">
            {{-- Status akun --}}
            <div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="mb-3 text-sm font-semibold text-slate-900">Status Akun</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-slate-500">Status</dt>
                        <dd><x-badge :color="$status->color()">{{ $status->label() }}</x-badge></dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Diaktivasi</dt>
                        <dd class="text-right text-slate-800">{{ $resident->claimed_at?->translatedFormat('d M Y, H:i') ?? 'Belum' }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-slate-500">Login terakhir</dt>
                        <dd class="text-right text-slate-800">{{ $resident->last_login_at?->translatedFormat('d M Y, H:i') ?? '—' }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Tindakan --}}
            <div class="space-y-3 rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <h2 class="text-sm font-semibold text-slate-900">Tindakan</h2>

                <form method="POST" action="{{ route('admin.residents.toggle', $resident) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        {{ $resident->is_verified ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                    </button>
                </form>

                @if ($resident->isClaimed())
                    <form method="POST" action="{{ route('admin.residents.reset-claim', $resident) }}"
                          onsubmit="return confirm('Reset aktivasi? Kata sandi dihapus dan warga harus klaim akun lagi lewat OTP.')">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-sm font-medium text-amber-800 hover:bg-amber-100">
                            Reset Aktivasi (Klaim Ulang)
                        </button>
                    </form>
                    <p class="text-xs text-slate-500">Gunakan jika warga ganti nomor HP atau lupa kata sandi.</p>
                @endif

                <form method="POST" action="{{ route('admin.residents.destroy', $resident) }}"
                      onsubmit="return confirm('Hapus warga ini? Seluruh surat, pengaduan, dan iuran miliknya ikut terhapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 hover:bg-red-100">
                        Hapus Warga
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>