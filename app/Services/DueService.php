<?php

namespace App\Services;

use App\Enums\DueStatus;
use App\Models\Due;
use App\Models\User;
use App\Support\Period;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DueService
{
    public function create(array $data, User $admin): Due
    {
        $paid = $data['status'] === DueStatus::Paid->value;

        return Due::create([
            'user_id'      => $data['user_id'],
            'month_year'   => $data['month_year'],
            'amount'       => $data['amount'],
            'status'       => $data['status'],
            'payment_date' => $paid ? $data['payment_date'] : null,
            'recorded_by'  => $admin->id,
        ]);
    }

    public function update(Due $due, array $data, User $admin): Due
    {
        $paid = $data['status'] === DueStatus::Paid->value;

        $due->update([
            'amount'       => $data['amount'],
            'status'       => $data['status'],
            'payment_date' => $paid ? $data['payment_date'] : null,
            'recorded_by'  => $admin->id,
        ]);

        return $due;
    }

    public function markPaid(Due $due, User $admin): Due
    {
        if ($due->status === DueStatus::Paid) {
            return $due;
        }

        $due->update([
            'status'       => DueStatus::Paid,
            'payment_date' => now()->toDateString(),
            'recorded_by'  => $admin->id,
        ]);

        return $due;
    }

    public function markUnpaid(Due $due, User $admin): Due
    {
        $due->update([
            'status'       => DueStatus::Unpaid,
            'payment_date' => null,
            'recorded_by'  => $admin->id,
        ]);

        return $due;
    }

    /**
     * Buat tagihan satu periode untuk semua warga AKTIF (is_verified) yang belum punya.
     * Aman dijalankan berulang: yang sudah ada dilewati.
     *
     * @return array{created:int, skipped:int}
     */
    public function generate(string $period, int $amount, User $admin): array
    {
        $residentIds = User::warga()->where('is_verified', true)->pluck('id');

        $existing = Due::where('month_year', $period)
            ->whereIn('user_id', $residentIds)
            ->pluck('user_id');

        $missing = $residentIds->diff($existing)->values();
        $now     = now();

        foreach ($missing->chunk(200) as $chunk) {
            Due::insertOrIgnore($chunk->map(fn (int $userId) => [
                'user_id'      => $userId,
                'month_year'   => $period,
                'amount'       => $amount,
                'status'       => DueStatus::Unpaid->value,
                'payment_date' => null,
                'recorded_by'  => $admin->id,
                'created_at'   => $now,
                'updated_at'   => $now,
            ])->all());
        }

        return [
            'created' => $missing->count(),
            'skipped' => $residentIds->count() - $missing->count(),
        ];
    }

    /** Jumlah warga aktif yang belum punya tagihan pada periode tertentu. */
    public function residentsWithoutDue(string $period): int
    {
        return User::warga()
            ->where('is_verified', true)
            ->whereDoesntHave('dues', fn (Builder $q) => $q->where('month_year', $period))
            ->count();
    }

    /**
     * Ringkasan satu periode.
     *
     * @return array{total:int, paid:int, unpaid:int, billed:int, collected:int, outstanding:int, rate:int}
     */
    public function periodSummary(string $period): array
    {
        $row = Due::query()
            ->where('month_year', $period)
            ->selectRaw('COUNT(*) as total_count')
            ->selectRaw('SUM(CASE WHEN status = ? THEN 1 ELSE 0 END) as paid_count', [DueStatus::Paid->value])
            ->selectRaw('COALESCE(SUM(amount), 0) as billed')
            ->selectRaw('COALESCE(SUM(CASE WHEN status = ? THEN amount ELSE 0 END), 0) as collected', [DueStatus::Paid->value])
            ->first();

        $total     = (int) $row->total_count;
        $paid      = (int) $row->paid_count;
        $billed    = (int) $row->billed;
        $collected = (int) $row->collected;

        return [
            'total'       => $total,
            'paid'        => $paid,
            'unpaid'      => $total - $paid,
            'billed'      => $billed,
            'collected'   => $collected,
            'outstanding' => $billed - $collected,
            'rate'        => $total > 0 ? (int) round($paid / $total * 100) : 0,
        ];
    }

    /**
     * Tagihan vs terkumpul untuk N periode terakhir (urut dari yang terlama).
     *
     * @return Collection<int, array{period:string, label:string, billed:int, collected:int}>
     */
    public function monthlyTrend(int $months = 6): Collection
    {
        $periods = collect(range($months - 1, 0))
            ->map(fn (int $i) => now()->startOfMonth()->subMonths($i)->format('Y-m'));

        $rows = Due::query()
            ->whereIn('month_year', $periods->all())
            ->select('month_year')
            ->selectRaw('SUM(amount) as billed')
            ->selectRaw('SUM(CASE WHEN status = ? THEN amount ELSE 0 END) as collected', [DueStatus::Paid->value])
            ->groupBy('month_year')
            ->get()
            ->keyBy('month_year');

        return $periods->map(fn (string $period) => [
            'period'    => $period,
            'label'     => Carbon::createFromFormat('!Y-m', $period)->translatedFormat('M'),
            'billed'    => (int) ($rows->get($period)?->billed ?? 0),
            'collected' => (int) ($rows->get($period)?->collected ?? 0),
        ]);
    }
}