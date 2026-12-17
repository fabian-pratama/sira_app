<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ResidentTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportResidentRequest;
use App\Services\ResidentImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ResidentImportController extends Controller
{
    public function create(): View
    {
        return view('admin.residents.import', ['maxRows' => ResidentImportService::MAX_ROWS]);
    }

    public function store(ImportResidentRequest $request, ResidentImportService $importer): RedirectResponse
    {
        $report = $importer->import($request->file('file'));

        return redirect()->route('admin.residents.import')
            ->with('import_report', $report)
            ->with('status', "Import selesai: {$report['created']} warga ditambahkan, {$report['skipped']} data dilewati.");
    }

    public function template(): BinaryFileResponse
    {
        return Excel::download(new ResidentTemplateExport(), 'template-import-warga.xlsx');
    }
}