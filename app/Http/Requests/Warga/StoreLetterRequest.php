<?php

namespace App\Http\Requests\Warga;

use App\Enums\LetterStatus;
use App\Enums\LetterType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role:warga
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['purpose' => trim((string) $this->input('purpose'))]);
    }

    public function rules(): array
    {
        return [
            'letter_type' => ['required', Rule::enum(LetterType::class)],
            'purpose'     => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'letter_type.required' => 'Pilih jenis surat.',
            'letter_type.enum'     => 'Jenis surat tidak valid.',
            'purpose.required'     => 'Keperluan wajib diisi.',
            'purpose.min'          => 'Keperluan minimal :min karakter.',
            'purpose.max'          => 'Keperluan maksimal :max karakter.',
        ];
    }

    /** Batasi jumlah pengajuan yang masih menunggu (anti-spam). */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $pending = $this->user()->letterRequests()
                    ->where('status', LetterStatus::Pending->value)
                    ->count();

                if ($pending >= (int) config('sira.letters.max_pending')) {
                    $validator->errors()->add(
                        'letter_type',
                        "Anda masih memiliki {$pending} pengajuan yang menunggu. Tunggu hingga diproses Pengurus RT."
                    );
                }
            },
        ];
    }
}