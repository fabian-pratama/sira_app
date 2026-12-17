<?php

namespace App\Policies;

use App\Models\Complaint;
use App\Models\User;

class ComplaintPolicy
{
    /** Admin melihat semua laporan, warga hanya laporannya sendiri (termasuk fotonya). */
    public function view(User $user, Complaint $complaint): bool
    {
        return $user->isAdmin() || $complaint->user_id === $user->id;
    }
}