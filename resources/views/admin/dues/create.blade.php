<x-layouts.app title="Tambah Tagihan">
    <a href="{{ route('admin.dues.index', ['period' => $period]) }}" class="text-sm text-slate-600 hover:underline">&larr; Kembali ke Iuran</a>
    <h1 class="mb-6 mt-2 text-2xl font-bold text-slate-900">Tambah Tagihan Manual</h1>

    <div class="max-w-2xl rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form method="POST" action="{{ route('admin.dues.store') }}" class="space-y-4">
            @csrf

            <x-select name="user_id" label="Warga" required>
                <option value="">— Pilih warga —</option>
                @foreach ($residents as $resident)
                    <option value="{{ $resident->id }}" @selected((string) old('user_id') === (string) $resident->id)>
                        {{ $resident->name }} — {{ \Illuminate\Support\Str::limit($resident->address, 40) }}
                    </option>
                @endforeach
            </x-select>

            <x-field name="month_year" label="Periode" type="month" :value="$period" required />

            <x-field name="amount" label="Nominal (Rp)" inputmode="numeric" :value="$defaultAmount" required
                     help="Boleh memakai titik pemisah, mis. 50.000." />

            <x-select name="status" label="Status" required>
                @foreach (\App\Enums\DueStatus::cases() as $option)
                    <option value="{{ $option->value }}" @selected(old('status', 'unpaid') === $option->value)>{{ $option->label() }}</option>
                @endforeach
            </x-select>

            <x-field name="payment_date" label="Tanggal Bayar" type="date" :max="now()->toDateString()"
                     help="Wajib diisi jika status Lunas. Diabaikan untuk status Belum Lunas." />

            <div class="flex items-center gap-3 pt-2">
                <x-button :full="false">Simpan</x-button>
                <a href="{{ route('admin.dues.index', ['period' => $period]) }}" class="text-sm text-slate-600 hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.app>