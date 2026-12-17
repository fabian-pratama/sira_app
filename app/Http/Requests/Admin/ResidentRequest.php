<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Support\ResidentRules;
use Illuminate\Foundation\Http\FormRequest;

class ResidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware role:admin
    }

    protected function prepareForValidation(): void
    {
        $input    = ResidentRules::sanitize($this->only(['nik', 'name', 'phone', 'email', 'address']));
        $resident = $this->route('resident');

        // NIK akun yang sudah aktif dikunci: abaikan perubahan apa pun dari form.
        if ($resident instanceof User && $resident->isClaimed()) {
            $input['nik'] = $resident->nik;
        }

        $this->merge($input);
    }

    public function rules(): array
    {
        $resident = $this->route('resident');

        return ResidentRules::rules($resident instanceof User ? $resident->id : null);
    }

    public function messages(): array
    {
        return ResidentRules::messages();
    }
}