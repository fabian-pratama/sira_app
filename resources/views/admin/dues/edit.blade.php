@use('App\Support\Period')

<x-layouts.app title="Edit Iuran">
    <a href="{{ route('admin.dues.index', ['period' => $due->month_year]) }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke Iuran</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Edit Iuran</h1>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="mb-5 divide-y divide-slate-100 rounded-lg bg-slate-50 px-4 text-sm ring-1 ring-slate-200">
            <div class="flex justify-between gap-4 py-2.5">
                <dt class="text-slate-500">Warga</dt>
                <dd class="font-medium text-slate-900">{{ $due->user->name }}</dd>
            </div>
            <div class="flex justify-between gap-4 py-2.5">
                <dt class="text-slate-500">Periode</dt>
                <dd class="text-slate-900">{{ Period::label($due->month_year) }}</dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('admin.dues.update', $due) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <x-field name="amount" label="Nominal (Rp)" inputmode="numeric" :value="$due->amount" required />

            <x-select name="status" label="Status" required>
                @foreach (\App\Enums\DueStatus::cases() as $option)
                    <option value="{{ $option->value }}" @selected(old('status', $due->status->value) === $option->value)>{{ $option->label() }}</option>
                @endforeach
            </x-select>

            <x-field name="payment_date" label="Tanggal Bayar" type="date"
                     :value="$due->payment_date?->format('Y-m-d')" :max="now()->toDateString()"
                     help="Wajib diisi jika status Lunas." />

            <div class="flex items-center gap-3 pt-2">
                <x-button :full="false">Simpan Perubahan</x-button>
                <a href="{{ route('admin.dues.index', ['period' => $due->month_year]) }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.dues.destroy', $due) }}" class="mt-6 border-t border-slate-100 pt-4"
              onsubmit="return confirm('Hapus tagihan ini? Tindakan ini tidak dapat dibatalkan.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-medium text-red-600 hover:underline">Hapus tagihan ini</button>
        </form>
    </div>
</x-layouts.app>