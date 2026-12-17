<?php

namespace App\Services;

use App\Enums\ComplaintStatus;
use App\Models\Complaint;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ComplaintService
{
    /** Simpan foto lalu catat laporan. Jika pencatatan gagal, file ikut dibersihkan. */
    public function create(User $user, array $data, UploadedFile $photo): Complaint
    {
        $disk = config('sira.complaints.disk');

        // Nama file diacak Laravel dan ekstensi ditentukan dari ISI file, bukan nama dari pengguna.
        $path = $photo->store(config('sira.complaints.directory'), $disk);

        try {
            return $user->complaints()->create([
                'title'       => $data['title'],
                'description' => $data['description'],
                'photo'       => $path,
                'status'      => ComplaintStatus::Pending,
            ]);
        } catch (Throwable $e) {
            Storage::disk($disk)->delete($path);

            throw $e;
        }
    }

    /** Ubah status; resolved_at terisi saat selesai dan dikosongkan bila dibuka kembali. */
    public function updateStatus(Complaint $complaint, ComplaintStatus $status): Complaint
    {
        $complaint->update([
            'status'      => $status,
            'resolved_at' => $status === ComplaintStatus::Resolved
                ? ($complaint->resolved_at ?? now())
                : null,
        ]);

        return $complaint;
    }
}