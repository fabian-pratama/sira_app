<?php

namespace App\Services;

use App\Imports\ResidentsImport;
use App\Support\ResidentRules;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Exceptions\NoTypeDetectedException;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;

class ResidentImportService
{
    public const MAX_ROWS = 500;

    /** Nama kolom yang diterima untuk tiap field (heading file otomatis di-slug: "No. WA" → "no_wa"). */
    private const COLUMN_ALIASES = [
        'nik'     => ['nik'],
        'name'    => ['nama', 'name', 'nama_lengkap'],
        'phone'   => ['no_wa', 'no_whatsapp', 'whatsapp', 'wa', 'phone', 'no_hp', 'hp', 'telepon'],
        'address' => ['alamat', 'address'],
        'email'   => ['email'],
    ];

    public function __construct(private readonly ResidentService $residents)
    {
    }

    /**
     * Baris valid disimpan, baris bermasalah dilewati dan dilaporkan.
     *
     * @return array{created:int, skipped:int, errors:array<int, array{no:int, nik:string, name:string, messages:array<int,string>}>}
     * @throws ValidationException
     */
    public function import(UploadedFile $file): array
    {
        $rows = $this->readRows($file);

        $valid     = [];
        $errors    = [];
        $seenNik   = [];
        $seenEmail = [];

        foreach ($rows as $index => $row) {
            $data = ResidentRules::sanitize([
                'nik'     => $this->numericText($this->field($row, 'nik')),
                'name'    => $this->field($row, 'name'),
                'phone'   => $this->numericText($this->field($row, 'phone')),
                'email'   => $this->field($row, 'email'),
                'address' => $this->field($row, 'address'),
            ]);

            $validator = Validator::make($data, ResidentRules::rules(), ResidentRules::messages());
            $messages  = $validator->fails() ? $validator->errors()->all() : [];

            if ($data['nik'] !== '' && isset($seenNik[$data['nik']])) {
                $messages[] = 'NIK ganda dengan data ke-'.$seenNik[$data['nik']].' di file yang sama.';
            }
            if ($data['email'] !== null && isset($seenEmail[$data['email']])) {
                $messages[] = 'Email ganda dengan data ke-'.$seenEmail[$data['email']].' di file yang sama.';
            }

            $number = $index + 1;

            if ($messages !== []) {
                $errors[] = [
                    'no'       => $number,
                    'nik'      => $data['nik'] !== '' ? $data['nik'] : '-',
                    'name'     => $data['name'] !== '' ? $data['name'] : '-',
                    'messages' => $messages,
                ];
                continue;
            }

            $seenNik[$data['nik']] = $number;
            if ($data['email'] !== null) {
                $seenEmail[$data['email']] = $number;
            }
            $valid[] = $data;
        }

        DB::transaction(function () use ($valid) {
            foreach ($valid as $data) {
                $this->residents->create($data);
            }
        });

        return [
            'created' => count($valid),
            'skipped' => count($errors),
            'errors'  => $errors,
        ];
    }

    private function readRows(UploadedFile $file): Collection
    {
        try {
            $sheets = Excel::toCollection(new ResidentsImport(), $file);
        } catch (NoTypeDetectedException|SpreadsheetException) {
            throw ValidationException::withMessages([
                'file' => 'File tidak dapat dibaca. Gunakan format .xlsx, .xls, atau .csv sesuai template.',
            ]);
        }

        $rows = ($sheets->first() ?? collect())->values();

        if ($rows->isEmpty()) {
            throw ValidationException::withMessages(['file' => 'File kosong atau tidak memiliki baris data.']);
        }

        if ($rows->count() > self::MAX_ROWS) {
            throw ValidationException::withMessages([
                'file' => 'Maksimal '.self::MAX_ROWS.' baris data per import. Pecah file Anda menjadi beberapa bagian.',
            ]);
        }

        $headings = $rows->first()->keys()->all();
        $missing  = [];

        foreach (['nik', 'name', 'phone', 'address'] as $target) {
            if (array_intersect(self::COLUMN_ALIASES[$target], $headings) === []) {
                $missing[] = self::COLUMN_ALIASES[$target][0];
            }
        }

        if ($missing !== []) {
            throw ValidationException::withMessages([
                'file' => 'Kolom wajib tidak ditemukan: '.implode(', ', $missing).'. Gunakan template yang disediakan.',
            ]);
        }

        return $rows;
    }

    private function field(Collection $row, string $target): mixed
    {
        foreach (self::COLUMN_ALIASES[$target] as $alias) {
            if ($row->has($alias)) {
                return $row->get($alias);
            }
        }

        return null;
    }

    /** Excel sering menyimpan NIK/nomor HP sebagai angka (float): ubah kembali ke teks tanpa notasi ilmiah. */
    private function numericText(mixed $value): string
    {
        if (is_int($value) || is_float($value)) {
            return sprintf('%.0f', $value);
        }

        return trim((string) $value);
    }
}