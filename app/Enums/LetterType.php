<?php

namespace App\Enums;

enum LetterType: string
{
    case Ktp       = 'ktp';
    case Kk        = 'kk';
    case Skck      = 'skck';
    case Kelahiran = 'kelahiran';
    case Domisili  = 'domisili';

    public function label(): string
    {
        return match ($this) {
            self::Ktp       => 'Pengantar KTP',
            self::Kk        => 'Pengantar Kartu Keluarga',
            self::Skck      => 'Pengantar SKCK',
            self::Kelahiran => 'Pengantar Akta Kelahiran',
            self::Domisili  => 'Keterangan Domisili',
        };
    }

    /** Objek pengurusan, dipakai pada kalimat "bermaksud mengurus …" di surat PDF. */
    public function subject(): string
    {
        return match ($this) {
            self::Ktp       => 'Kartu Tanda Penduduk (KTP)',
            self::Kk        => 'Kartu Keluarga (KK)',
            self::Skck      => 'Surat Keterangan Catatan Kepolisian (SKCK)',
            self::Kelahiran => 'Akta Kelahiran',
            self::Domisili  => 'Surat Keterangan Domisili',
        };
    }
}