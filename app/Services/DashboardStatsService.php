<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\Due;
use App\Models\LetterRequest;
use App\Models\User;
use App\Support\Period;

class DashboardStatsService
{
    public function __construct(private readonly DueService $dues)
    {
    }

    public function forAdmin(): array
    {
        $period = Period::current();

        return [
            'period'       => $period,
            'period_label' => Period::label($period),

            'residents' => [
                'total'     => User::warga()->count(),
                'active'    => User::warga()->where('is_verified', true)->whereNotNull('claimed_at')->count(),
                'unclaimed' => User::warga()->where('is_verified', true)->whereNull('claimed_at')->count(),
                'inactive'  => User::warga()->where('is_verified', false)->count(),
            ],

            'letters_pending'    => LetterRequest::pending()->count(),
            'complaints_pending' => Complaint::pending()->count(),
            'complaints_open'    => Complaint::unresolved()->count(),

            'dues'              => $this->dues->periodSummary($period),
            'income_total'      => (int) Due::paid()->sum('amount'),
            'outstanding_total' => (int) Due::unpaid()->sum('amount'),
            'trend'             => $this->dues->monthlyTrend(6),

            'recent_letters'    => LetterRequest::pending()->with('user:id,name')->latest()->limit(5)->get(),
            'recent_complaints' => Complaint::unresolved()->with('user:id,name')->latest()->limit(5)->get(),
        ];
    }

    public function forWarga(User $user): array
    {
        $period = Period::current();

        return [
            'period'       => $period,
            'period_label' => Period::label($period),

            'current_due'  => $user->dues()->where('month_year', $period)->first(),
            'unpaid_count' => $user->dues()->unpaid()->count(),
            'unpaid_total' => (int) $user->dues()->unpaid()->sum('amount'),

            'letters_pending' => $user->letterRequests()->pending()->count(),
            'complaints_open' => $user->complaints()->unresolved()->count(),

            'recent_letters'    => $user->letterRequests()->latest()->limit(3)->get(),
            'recent_complaints' => $user->complaints()->latest()->limit(3)->get(),
        ];
    }
}