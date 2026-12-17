<?php

namespace App\Http\Controllers\Admin;

use App\Enums\LetterStatus;
use App\Exceptions\LetterRequestException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectLetterRequest;
use App\Models\LetterRequest;
use App\Services\LetterRequestService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterRequestController extends Controller
{
    public function __construct(private readonly LetterRequestService $letters)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = LetterStatus::tryFrom((string) $request->query('status', ''));

        $letters = LetterRequest::query()
            ->with('user:id,name,nik')
            ->when($status, fn (Builder $query, LetterStatus $s) => $query->where('status', $s->value))
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function (Builder $q) use ($like) {
                    $q->where('letter_number', 'like', $like)
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like)->orWhere('nik', 'like', $like));
                });
            })
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END") // yang menunggu tampil paling atas
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = LetterRequest::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.letters.index', [
            'letters' => $letters,
            'search'  => $search,
            'status'  => $status,
            'counts'  => [
                'pending'  => (int) ($counts[LetterStatus::Pending->value] ?? 0),
                'approved' => (int) ($counts[LetterStatus::Approved->value] ?? 0),
                'rejected' => (int) ($counts[LetterStatus::Rejected->value] ?? 0),
            ],
        ]);
    }

    public function show(LetterRequest $letter): View
    {
        return view('admin.letters.show', ['letter' => $letter->load(['user', 'processor'])]);
    }

    public function approve(Request $request, LetterRequest $letter): RedirectResponse
    {
        try {
            $letter = $this->letters->approve($letter, $request->user());
        } catch (LetterRequestException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.letters.show', $letter)
            ->with('status', "Pengajuan disetujui. Nomor surat: {$letter->letter_number}.");
    }

    public function reject(RejectLetterRequest $request, LetterRequest $letter): RedirectResponse
    {
        try {
            $this->letters->reject($letter, $request->user(), $request->validated('admin_note'));
        } catch (LetterRequestException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('admin.letters.show', $letter)->with('status', 'Pengajuan ditolak.');
    }
}