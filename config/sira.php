<?php

return [

    'otp' => [
        'length'                  => 6,
        'ttl_minutes'             => (int) env('SIRA_OTP_TTL', 5),
        'max_attempts'            => 5,
        'resend_cooldown'         => 60,
        'max_per_hour'            => 5,
        'verified_window_minutes' => 10,
    ],

    'claim' => [
        'max_attempts'  => 5,
        'decay_minutes' => 15,
    ],

    'whatsapp' => [
        'driver' => env('SIRA_WA_DRIVER', 'log'), // log | fonnte
    ],

    'rt' => [
        'rt'        => env('SIRA_RT', '01'),
        'rw'        => env('SIRA_RW', '05'),
        'kelurahan' => env('SIRA_KELURAHAN', 'Nama Kelurahan'),
        'kecamatan' => env('SIRA_KECAMATAN', 'Nama Kecamatan'),
        'city'      => env('SIRA_CITY', 'Surakarta'),
        'chairman'  => env('SIRA_CHAIRMAN'),
    ],

    'letters' => [
        'max_pending' => 3,
    ],

    /*
    | Pengaduan warga. Foto disimpan di disk PRIVAT dan hanya dilayani lewat route
    | yang memeriksa hak akses (pelapor atau admin).
    */
    'complaints' => [
        'disk'         => 'local',
        'directory'    => 'complaints',
        'max_photo_kb' => 5120, // 5 MB
        'max_per_day'  => 5,    // batas laporan per warga per 24 jam
    ],

    'default_due_amount' => (int) env('SIRA_DEFAULT_DUE', 50000),

];