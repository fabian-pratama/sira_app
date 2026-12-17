<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Admin / Pengurus RT (sudah aktif)
        User::updateOrCreate(
            ['nik' => '3372000000000001'],
            [
                'name'        => 'Budi Santoso',
                'email'       => 'admin@sira.test',
                'phone'       => '6281200000001',
                'address'     => 'Jl. Melati No. 1, RT 01/RW 05, Surakarta',
                'password'    => 'password',
                'role'        => UserRole::Admin,
                'is_verified' => true,
                'claimed_at'  => now(),
            ]
        );

        // 2) Warga SUDAH aktif
        User::updateOrCreate(
            ['nik' => '3372000000000002'],
            [
                'name'        => 'Siti Aminah',
                'email'       => 'siti@sira.test',
                'phone'       => '6281200000002',
                'address'     => 'Jl. Melati No. 2, RT 01/RW 05, Surakarta',
                'password'    => 'password',
                'role'        => UserRole::Warga,
                'is_verified' => true,
                'claimed_at'  => now(),
            ]
        );

        // 3) Warga BELUM diklaim #1 (password null)
        User::updateOrCreate(
            ['nik' => '3372000000000003'],
            [
                'name'        => 'Agus Prasetyo',
                'email'       => null,
                'phone'       => '6281200000003',
                'address'     => 'Jl. Melati No. 3, RT 01/RW 05, Surakarta',
                'password'    => null,
                'role'        => UserRole::Warga,
                'is_verified' => true,
                'claimed_at'  => null,
            ]
        );

        // 4) Warga BELUM diklaim #2 (password null)
        User::updateOrCreate(
            ['nik' => '3372000000000004'],
            [
                'name'        => 'Dewi Lestari',
                'email'       => null,
                'phone'       => '6281200000004',
                'address'     => 'Jl. Melati No. 4, RT 01/RW 05, Surakarta',
                'password'    => null,
                'role'        => UserRole::Warga,
                'is_verified' => true,
                'claimed_at'  => null,
            ]
        );
    }
}