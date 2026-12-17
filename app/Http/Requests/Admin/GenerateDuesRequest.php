<?php

namespace App\Http\Requests\Admin;

use App\Support\Period;
use Illuminate\Foundation\Http\FormRequest;

class GenerateDuesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $amount = preg_replace('/\D+/', '', (string) $this->input('amount'));

        $this->merge(['amount' => $amount === '' ? null : $amount]);
    }

    public function rules(): array
    {
        return [
            'month_year' => ['required', 'regex:'.Period::PATTERN],
            'amount'     => ['required', 'integer', 'min:1000', 'max:10000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'month_year.required' => 'Periode wajib diisi.',
            'month_year.regex'    => 'Format periode tidak valid.',
            'amount.required'     => 'Nominal wajib diisi.',
            'amount.integer'      => 'Nominal harus berupa angka.',
            'amount.min'          => 'Nominal minimal Rp 1.000.',
            'amount.max'          => 'Nominal maksimal Rp 10.000.000.',
        ];
    }
}