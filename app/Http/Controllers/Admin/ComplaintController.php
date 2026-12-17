<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ComplaintStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateComplaintStatusRequest;
use App\Models\Complaint;
use App\Services\ComplaintService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(private readonly ComplaintService $complaints)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = ComplaintStatus::tryFrom((string) $request->query('status', ''));

        $complaints = Complaint::query()
            ->with('user:id,name,address')
            ->when($status, fn (Builder $query, ComplaintStatus $s) => $query->where('status', $s->value))
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function (Builder $q) use ($like) {
                    $q->where('title', 'like', $like)
                        ->orWhereHas('user', fn (Builder $u) => $u->where('name', 'like', $like));
                });
            })
            ->orderByRaw("CASE status WHEN 'pending' THEN 0 WHEN 'process' THEN 1 ELSE 2 END")
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = Complaint::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.complaints.index', [
            'complaints' => $complaints,
            'search'     => $search,
            'status'     => $status,
            'counts'     => [
                'pending'  => (int) ($counts[ComplaintStatus::Pending->value] ?? 0),
                'process'  => (int) ($counts[ComplaintStatus::Process->value] ?? 0),
                'resolved' => (int) ($counts[ComplaintStatus::Resolved->value] ?? 0),
            ],
        ]);
    }

    public function show(Complaint $complaint): View
    {
        return view('admin.complaints.show', ['complaint' => $complaint->load('user')]);
    }

    public function updateStatus(UpdateComplaintStatusRequest $request, Complaint $complaint): RedirectResponse
    {
        $newStatus = ComplaintStatus::from($request->validated('status'));

        $this->complaints->updateStatus($complaint, $newStatus);

        return back()->with('status', "Status pengaduan diperbarui menjadi \"{$newStatus->label()}\".");
    }
}