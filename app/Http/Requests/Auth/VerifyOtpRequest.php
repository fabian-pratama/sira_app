<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'otp' => preg_replace('/\D+/', '', (string) $this->input('otp')),
        ]);
    }

    public function rules(): array
    {
        return [
            'otp' => ['required', 'digits:'.config('sira.otp.length')],
        ];
    }

    public function messages(): array
    {
        return [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus terdiri dari :digits digit angka.',
        ];
    }
}