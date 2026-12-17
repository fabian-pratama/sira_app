<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ResidentService
{
    /** Warga baru dari admin: belum punya password, siap diklaim lewat OTP. */
    public function create(array $data): User
    {
        return User::create([
            'nik'         => $data['nik'],
            'name'        => $data['name'],
            'email'       => $data['email'] ?? null,
            'phone'       => $data['phone'],
            'address'     => $data['address'],
            'password'    => null,
            'role'        => UserRole::Warga,
            'is_verified' => true,
            'claimed_at'  => null,
        ]);
    }

    public function update(User $resident, array $data): User
    {
        $resident->update(Arr::only($data, ['nik', 'name', 'email', 'phone', 'address']));

        return $resident;
    }

    /**
     * Aktifkan/nonaktifkan akun. Akun nonaktif tidak bisa klaim maupun login,
     * dan yang sedang login otomatis dikeluarkan oleh middleware EnsureAccountActive.
     */
    public function toggleActive(User $resident): User
    {
        $resident->update(['is_verified' => ! $resident->is_verified]);

        return $resident;
    }

    /** Kembalikan ke "belum diklaim" (mis. warga ganti HP / lupa password). */
    public function resetClaim(User $resident): User
    {
        DB::transaction(function () use ($resident) {
            $resident->forceFill([
                'password'       => null,
                'claimed_at'     => null,
                'remember_token' => null,
            ])->save();

            // Batalkan OTP yang masih menggantung
            $resident->accountOtps()->whereNull('consumed_at')->update(['consumed_at' => now()]);
        });

        return $resident;
    }

        /** Hapus warga beserta file foto pengaduannya (DB hanya menghapus barisnya, bukan file). */
    public function delete(User $resident): void
    {
        $photos = $resident->complaints()->whereNotNull('photo')->pluck('photo')->all();

        $resident->delete();

        if ($photos !== []) {
            Storage::disk(config('sira.complaints.disk'))->delete($photos);
        }
    }
}