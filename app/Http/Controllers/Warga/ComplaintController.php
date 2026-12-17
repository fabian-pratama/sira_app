<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Http\Requests\Warga\StoreComplaintRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $complaints)
    {
    }

    public function index(Request $request): View
    {
        return view('warga.complaints.index', [
            'complaints' => $request->user()->complaints()->latest()->paginate(9),
        ]);
    }

    public function create(): View
    {
        return view('warga.complaints.create');
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $complaint = $this->complaints->create(
            $request->user(),
            $request->validated(),
            $request->file('photo'),
        );

        return redirect()->route('warga.complaints.show', $complaint)
            ->with('status', 'Laporan terkirim. Pengurus RT akan menindaklanjutinya.');
    }

    public function show(Complaint $complaint): View
    {
        Gate::authorize('view', $complaint);

        return view('warga.complaints.show', ['complaint' => $complaint]);
    }
}