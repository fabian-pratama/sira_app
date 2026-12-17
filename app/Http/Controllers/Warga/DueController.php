<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Support\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DueController extends Controller
{
    public function index(Request $request): View
    {
        $user   = $request->user();
        $period = Period::current();

        return view('warga.dues.index', [
            'dues'         => $user->dues()->orderByDesc('month_year')->paginate(12),
            'currentDue'   => $user->dues()->where('month_year', $period)->first(),
            'periodLabel'  => Period::label($period),
            'unpaidCount'  => $user->dues()->unpaid()->count(),
            'unpaidTotal'  => (int) $user->dues()->unpaid()->sum('amount'),
            'paidThisYear' => (int) $user->dues()->paid()->where('month_year', 'like', now()->year.'-%')->sum('amount'),
        ]);
    }
}