<?php

namespace App\Support;

use Illuminate\Validation\Rule;

final class ResidentRules
{
    /** Rapikan input mentah: NIK hanya angka, nomor WA ternormalisasi, email huruf kecil. */
    public static function sanitize(array $input): array
    {
        $email = trim((string) ($input['email'] ?? ''));

        return [
            'nik'     => preg_replace('/\D+/', '', (string) ($input['nik'] ?? '')),
            'name'    => preg_replace('/\s+/', ' ', trim((string) ($input['name'] ?? ''))),
            'phone'   => PhoneNumber::normalize((string) ($input['phone'] ?? '')),
            'email'   => $email === '' ? null : mb_strtolower($email),
            'address' => trim((string) ($input['address'] ?? '')),
        ];
    }

    public static function rules(?int $ignoreId = null): array
    {
        return [
            'nik'     => ['required', 'digits:16', Rule::unique('users', 'nik')->ignore($ignoreId)],
            'name'    => ['required', 'string', 'max:100'],
            'phone'   => ['required', 'regex:/^628\d{7,12}$/'],
            'email'   => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($ignoreId)],
            'address' => ['required', 'string', 'max:500'],
        ];
    }

    public static function messages(): array
    {
        return [
            'nik.required'     => 'NIK wajib diisi.',
            'nik.digits'       => 'NIK harus 16 digit angka.',
            'nik.unique'       => 'NIK sudah terdaftar.',
            'name.required'    => 'Nama wajib diisi.',
            'name.max'         => 'Nama maksimal :max karakter.',
            'phone.required'   => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'      => 'Format nomor WhatsApp tidak valid (contoh: 081234567890).',
            'email.email'      => 'Format email tidak valid.',
            'email.unique'     => 'Email sudah dipakai akun lain.',
            'address.required' => 'Alamat wajib diisi.',
            'address.max'      => 'Alamat maksimal :max karakter.',
        ];
    }
}