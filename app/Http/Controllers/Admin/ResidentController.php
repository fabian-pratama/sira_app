<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AccountStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResidentRequest;
use App\Models\User;
use App\Services\ResidentService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResidentController extends Controller
{
    public function __construct(private readonly ResidentService $residents)
    {
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = AccountStatus::tryFrom((string) $request->query('status', ''));

        $residents = User::warga()
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%' . addcslashes($search, '%_\\') . '%';
                $digits = preg_replace('/\D+/', '', $search);
                $phone = ltrim($digits, '0'); // "0812…" dicari sebagai "812…" karena tersimpan 62812…
    
                $query->where(function (Builder $q) use ($like, $digits, $phone) {
                    $q->where('name', 'like', $like)->orWhere('address', 'like', $like);

                    if ($digits !== '') {
                        $q->orWhere('nik', 'like', "%{$digits}%");
                    }
                    if ($phone !== '') {
                        $q->orWhere('phone', 'like', "%{$phone}%");
                    }
                });
            })
            ->when($status, fn(Builder $query, AccountStatus $s) => $this->filterByStatus($query, $s))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.residents.index', [
            'residents' => $residents,
            'search' => $search,
            'status' => $status,
            'stats' => $this->stats(),
        ]);
    }

    public function create(): View
    {
        return view('admin.residents.create');
    }

    public function store(ResidentRequest $request): RedirectResponse
    {
        $resident = $this->residents->create($request->validated());

        return redirect()->route('admin.residents.index')
            ->with('status', "Warga {$resident->name} ditambahkan. Warga dapat mengaktifkan akun lewat halaman Aktivasi.");
    }

    public function edit(User $resident): View
    {
        return view('admin.residents.edit', [
            'resident' => $resident,
            'status' => AccountStatus::of($resident),
        ]);
    }

    public function update(ResidentRequest $request, User $resident): RedirectResponse
    {
        $this->residents->update($resident, $request->validated());

        return redirect()->route('admin.residents.index')
            ->with('status', "Data {$resident->name} diperbarui.");
    }

    public function destroy(User $resident): RedirectResponse
    {
        $name = $resident->name;
        $this->residents->delete($resident); // surat, pengaduan (+ fotonya), dan iuran ikut terhapus

        return redirect()->route('admin.residents.index')->with('status', "Data {$name} dihapus.");
    }

    public function toggleActive(User $resident): RedirectResponse
    {
        $this->residents->toggleActive($resident);

        $message = $resident->is_verified
            ? "Akun {$resident->name} diaktifkan kembali."
            : "Akun {$resident->name} dinonaktifkan.";

        return back()->with('status', $message);
    }

    public function resetClaim(User $resident): RedirectResponse
    {
        if (!$resident->isClaimed()) {
            return back()->with('status', 'Akun ini belum diklaim, tidak ada yang perlu direset.');
        }

        $this->residents->resetClaim($resident);

        return back()->with('status', "Aktivasi {$resident->name} direset. Warga perlu mengklaim akun lagi lewat OTP.");
    }

    // ───────────── helper privat ─────────────

    private function filterByStatus(Builder $query, AccountStatus $status): Builder
    {
        return match ($status) {
            AccountStatus::Active => $query->where('is_verified', true)->whereNotNull('claimed_at'),
            AccountStatus::Unclaimed => $query->where('is_verified', true)->whereNull('claimed_at'),
            AccountStatus::Inactive => $query->where('is_verified', false),
        };
    }

    private function stats(): array
    {
        return [
            'total' => User::warga()->count(),
            'active' => $this->filterByStatus(User::warga(), AccountStatus::Active)->count(),
            'unclaimed' => $this->filterByStatus(User::warga(), AccountStatus::Unclaimed)->count(),
            'inactive' => $this->filterByStatus(User::warga(), AccountStatus::Inactive)->count(),
        ];
    }
}