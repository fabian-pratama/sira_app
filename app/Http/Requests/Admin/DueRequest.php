<?php

namespace App\Http\Requests\Admin;

use App\Enums\DueStatus;
use App\Support\Period;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role:admin
    }

    protected function prepareForValidation(): void
    {
        // "50.000" / "Rp 50.000" → "50000"
        $amount = preg_replace('/\D+/', '', (string) $this->input('amount'));

        $this->merge([
            'amount'       => $amount === '' ? null : $amount,
            // Tanggal bayar hanya bermakna untuk status Lunas
            'payment_date' => $this->input('status') === DueStatus::Paid->value
                ? ($this->input('payment_date') ?: null)
                : null,
        ]);
    }

    public function rules(): array
    {
        $rules = [
            'amount'       => ['required', 'integer', 'min:1000', 'max:10000000'],
            'status'       => ['required', Rule::enum(DueStatus::class)],
            'payment_date' => ['nullable', 'required_if:status,paid', 'date', 'before_or_equal:today'],
        ];

        // Warga dan periode hanya ditentukan saat membuat tagihan baru (terkunci saat edit)
        if (! $this->route('due')) {
            $rules['user_id'] = ['required', Rule::exists('users', 'id')->where('role', 'warga')];
            $rules['month_year'] = [
                'required',
                'regex:'.Period::PATTERN,
                Rule::unique('dues', 'month_year')->where('user_id', $this->input('user_id')),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'user_id.required'            => 'Pilih warga.',
            'user_id.exists'              => 'Warga tidak ditemukan.',
            'month_year.required'         => 'Periode wajib diisi.',
            'month_year.regex'            => 'Format periode tidak valid.',
            'month_year.unique'           => 'Tagihan untuk warga dan periode ini sudah ada.',
            'amount.required'             => 'Nominal wajib diisi.',
            'amount.integer'              => 'Nominal harus berupa angka.',
            'amount.min'                  => 'Nominal minimal Rp 1.000.',
            'amount.max'                  => 'Nominal maksimal Rp 10.000.000.',
            'status.required'             => 'Status wajib dipilih.',
            'status.enum'                 => 'Status tidak valid.',
            'payment_date.required_if'    => 'Tanggal bayar wajib diisi untuk status Lunas.',
            'payment_date.date'           => 'Format tanggal bayar tidak valid.',
            'payment_date.before_or_equal' => 'Tanggal bayar tidak boleh di masa depan.',
        ];
    }
}