<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectLetterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role:admin
    }

    public function rules(): array
    {
        return [
            'admin_note' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'admin_note.required' => 'Alasan penolakan wajib diisi agar warga tahu apa yang perlu diperbaiki.',
            'admin_note.min'      => 'Alasan penolakan minimal :min karakter.',
            'admin_note.max'      => 'Alasan penolakan maksimal :max karakter.',
        ];
    }
}