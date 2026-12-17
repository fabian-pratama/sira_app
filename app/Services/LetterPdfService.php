<?php

namespace App\Services;

use App\Models\LetterRequest;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as PdfDocument;
use Illuminate\Support\Str;

class LetterPdfService
{
    public function make(LetterRequest $letter): PdfDocument
    {
        $letter->loadMissing(['user', 'processor']);

        return Pdf::loadView('pdf.letter', [
            'letter'   => $letter,
            'resident' => $letter->user,
            'rt'       => config('sira.rt'),
            'signer'   => config('sira.rt.chairman') ?: ($letter->processor?->name ?? '..............................'),
        ])->setPaper('a4', 'portrait');
    }

    public function filename(LetterRequest $letter): string
    {
        $number = Str::slug(str_replace('/', '-', (string) $letter->letter_number));

        return "surat-pengantar-{$number}.pdf";
    }
}