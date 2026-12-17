<?php

namespace App\Http\Requests\Warga;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware role:warga
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title'       => trim((string) $this->input('title')),
            'description' => trim((string) $this->input('description')),
        ]);
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            // Dicek dari isi file (bukan sekadar ekstensi). SVG otomatis ditolak oleh aturan "image".
            'photo'       => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('sira.complaints.max_photo_kb')],
        ];
    }

    public function messages(): array
    {
        $maxMb = round(config('sira.complaints.max_photo_kb') / 1024);

        return [
            'title.required'       => 'Judul laporan wajib diisi.',
            'title.min'            => 'Judul minimal :min karakter.',
            'title.max'            => 'Judul maksimal :max karakter.',
            'description.required' => 'Deskripsi kejadian wajib diisi.',
            'description.min'      => 'Deskripsi minimal :min karakter agar pengurus memahami masalahnya.',
            'description.max'      => 'Deskripsi maksimal :max karakter.',
            'photo.required'       => 'Foto bukti wajib dilampirkan.',
            'photo.image'          => 'Berkas harus berupa gambar.',
            'photo.mimes'          => 'Foto harus berformat JPG, PNG, atau WebP.',
            'photo.max'            => "Ukuran foto maksimal {$maxMb} MB.",
            'photo.uploaded'       => "Foto gagal diunggah. Pastikan ukurannya tidak melebihi {$maxMb} MB.",
        ];
    }

    /** Batasi jumlah laporan per 24 jam (anti-spam). */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                $today = $this->user()->complaints()
                    ->where('created_at', '>=', now()->subDay())
                    ->count();

                if ($today >= (int) config('sira.complaints.max_per_day')) {
                    $validator->errors()->add(
                        'title',
                        'Anda sudah mengirim '.$today.' laporan dalam 24 jam terakhir. Silakan coba lagi besok.'
                    );
                }
            },
        ];
    }
}