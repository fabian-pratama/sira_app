<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

/**
 * Template kosong. Kolom NIK dan No. WA diformat sebagai TEKS agar Excel
 * tidak mengubah NIK 16 digit menjadi 3,372E+15 dan tidak menghapus angka 0 di depan nomor HP.
 */
class ResidentTemplateExport implements FromArray, WithHeadings, WithEvents, ShouldAutoSize
{
    public function headings(): array
    {
        return ['nik', 'nama', 'no_wa', 'alamat', 'email'];
    }

    public function array(): array
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                foreach (['A', 'C'] as $column) {
                    $sheet->getStyle("{$column}2:{$column}1000")
                        ->getNumberFormat()
                        ->setFormatCode(NumberFormat::FORMAT_TEXT);
                }
            },
        ];
    }
}