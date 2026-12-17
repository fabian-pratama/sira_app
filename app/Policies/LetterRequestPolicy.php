<?php

namespace App\Policies;

use App\Models\LetterRequest;
use App\Models\User;

class LetterRequestPolicy
{
    /** Admin boleh melihat semua, warga hanya miliknya sendiri. */
    public function view(User $user, LetterRequest $letterRequest): bool
    {
        return $user->isAdmin() || $letterRequest->user_id === $user->id;
    }

    /** PDF hanya untuk surat yang sudah disetujui. */
    public function print(User $user, LetterRequest $letterRequest): bool
    {
        return $this->view($user, $letterRequest) && $letterRequest->isApproved();
    }
}