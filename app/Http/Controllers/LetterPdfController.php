<?php

namespace App\Http\Controllers;

use App\Models\LetterRequest;
use App\Services\LetterPdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class LetterPdfController extends Controller
{
    /** ?download=1 untuk mengunduh, tanpa parameter untuk menampilkan di browser. */
    public function __invoke(Request $request, LetterRequest $letter, LetterPdfService $pdf): Response
    {
        Gate::authorize('print', $letter);

        $document = $pdf->make($letter);
        $filename = $pdf->filename($letter);

        return $request->boolean('download')
            ? $document->download($filename)
            : $document->stream($filename);
    }
}