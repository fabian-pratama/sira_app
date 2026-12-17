<?php

namespace App\Http\Requests\Auth;

use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class ClaimRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Rapikan input dulu sebelum divalidasi
    protected function prepareForValidation(): void
    {
        $this->merge([
            'nik'   => preg_replace('/\D+/', '', (string) $this->input('nik')),
            'phone' => PhoneNumber::normalize((string) $this->input('phone')),
        ]);
    }

    public function rules(): array
    {
        return [
            'nik'   => ['required', 'digits:16'],
            'phone' => ['required', 'regex:/^628\d{7,12}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required'   => 'NIK wajib diisi.',
            'nik.digits'     => 'NIK harus terdiri dari 16 digit angka.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'phone.regex'    => 'Format nomor WhatsApp tidak valid. Contoh: 081234567890.',
        ];
    }
}