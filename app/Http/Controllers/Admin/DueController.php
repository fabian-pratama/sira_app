<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DueStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DueRequest;
use App\Http\Requests\Admin\GenerateDuesRequest;
use App\Models\Due;
use App\Models\User;
use App\Services\DueService;
use App\Support\Period;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DueController extends Controller
{
    public function __construct(private readonly DueService $dues)
    {
    }

    public function index(Request $request): View
    {
        $period = Period::orCurrent($request->query('period'));
        $status = DueStatus::tryFrom((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $dues = Due::query()
            ->with('user:id,name,address')
            ->where('month_year', $period)
            ->when($status, fn (Builder $query, DueStatus $s) => $query->where('status', $s->value))
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';

                $query->whereHas('user', fn (Builder $u) => $u->where('name', 'like', $like));
            })
            ->orderByRaw("CASE WHEN status = 'unpaid' THEN 0 ELSE 1 END") // belum lunas di atas
            ->orderBy(User::select('name')->whereColumn('users.id', 'dues.user_id'))
            ->paginate(15)
            ->withQueryString();

        return view('admin.dues.index', [
            'dues'          => $dues,
            'period'        => $period,
            'periodLabel'   => Period::label($period),
            'status'        => $status,
            'search'        => $search,
            'summary'       => $this->dues->periodSummary($period),
            'missing'       => $this->dues->residentsWithoutDue($period),
            'defaultAmount' => (int) config('sira.default_due_amount'),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.dues.create', [
            'residents'     => User::warga()->where('is_verified', true)->orderBy('name')->get(['id', 'name', 'address']),
            'period'        => Period::orCurrent($request->query('period')),
            'defaultAmount' => (int) config('sira.default_due_amount'),
        ]);
    }

    public function store(DueRequest $request): RedirectResponse
    {
        $due = $this->dues->create($request->validated(), $request->user());

        return redirect()->route('admin.dues.index', ['period' => $due->month_year])
            ->with('status', 'Tagihan iuran ditambahkan.');
    }

    public function edit(Due $due): View
    {
        return view('admin.dues.edit', ['due' => $due->load('user')]);
    }

    public function update(DueRequest $request, Due $due): RedirectResponse
    {
        $this->dues->update($due, $request->validated(), $request->user());

        return redirect()->route('admin.dues.index', ['period' => $due->month_year])
            ->with('status', 'Data iuran diperbarui.');
    }

    public function destroy(Due $due): RedirectResponse
    {
        $due->delete();

        return redirect()->route('admin.dues.index', ['period' => $due->month_year])
            ->with('status', 'Tagihan iuran dihapus.');
    }

    public function pay(Request $request, Due $due): RedirectResponse
    {
        $this->dues->markPaid($due, $request->user());

        return back()->with('status', "Iuran {$due->user->name} ditandai lunas.");
    }

    public function unpay(Request $request, Due $due): RedirectResponse
    {
        $this->dues->markUnpaid($due, $request->user());

        return back()->with('status', "Pelunasan iuran {$due->user->name} dibatalkan.");
    }

    public function generate(GenerateDuesRequest $request): RedirectResponse
    {
        $result = $this->dues->generate(
            $request->validated('month_year'),
            (int) $request->validated('amount'),
            $request->user(),
        );

        return redirect()->route('admin.dues.index', ['period' => $request->validated('month_year')])
            ->with('status', "{$result['created']} tagihan dibuat, {$result['skipped']} warga sudah punya tagihan periode ini.");
    }
}