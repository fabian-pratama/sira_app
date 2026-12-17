<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Hanya mendefinisikan CARA membaca file (baris 1 = heading, baris kosong dilewati).
 * Validasi dan penyimpanan dilakukan di ResidentImportService.
 */
class ResidentsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows
{
    public function collection(Collection $rows): void
    {
        // Tidak dipakai: data diambil lewat Excel::toCollection() di service.
    }
}