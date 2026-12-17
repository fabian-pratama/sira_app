<?php

namespace App\Http\Controllers\Warga;

use App\Enums\LetterType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Warga\StoreLetterRequest;
use App\Models\LetterRequest;
use App\Services\LetterRequestService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LetterRequestController extends Controller
{
    public function __construct(private readonly LetterRequestService $letters)
    {
    }

    public function index(Request $request): View
    {
        return view('warga.letters.index', [
            'letters' => $request->user()->letterRequests()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('warga.letters.create', ['types' => LetterType::cases()]);
    }

    public function store(StoreLetterRequest $request): RedirectResponse
    {
        $letter = $this->letters->create($request->user(), $request->validated());

        return redirect()->route('warga.letters.show', $letter)
            ->with('status', 'Pengajuan surat terkirim. Mohon tunggu persetujuan Pengurus RT.');
    }

    public function show(LetterRequest $letter): View
    {
        Gate::authorize('view', $letter);

        return view('warga.letters.show', ['letter' => $letter->load('processor')]);
    }
}