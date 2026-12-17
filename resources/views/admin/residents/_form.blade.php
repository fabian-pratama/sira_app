@php $locked = (bool) $resident?->isClaimed(); @endphp

<x-field name="nik" label="NIK" :value="$resident?->nik" inputmode="numeric" maxlength="16"
         autocomplete="off" required
         :disabled="$locked" :class="$locked ? 'bg-slate-100 text-slate-500' : ''"
         :help="$locked ? 'NIK tidak dapat diubah karena akun sudah aktif.' : '16 digit angka.'" />

<x-field name="name" label="Nama Lengkap" :value="$resident?->name" maxlength="100" required />

<x-field name="phone" label="Nomor WhatsApp" type="tel" inputmode="tel"
         :value="$resident ? \App\Support\PhoneNumber::toLocal($resident->phone) : null"
         placeholder="08xxxxxxxxxx" required
         help="Format bebas (0812…, +62812…), otomatis disimpan sebagai 62812…. Nomor ini dipakai untuk OTP." />

<x-field name="email" label="Email (opsional)" type="email" :value="$resident?->email" maxlength="150" />

<x-textarea name="address" label="Alamat" :value="$resident?->address" rows="3" required />