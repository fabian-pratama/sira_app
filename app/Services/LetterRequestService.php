<?php

namespace App\Services;

use App\Enums\LetterStatus;
use App\Exceptions\LetterRequestException;
use App\Models\LetterRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class LetterRequestService
{
    private const ROMAN_MONTHS = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];

    public function create(User $user, array $data): LetterRequest
    {
        return $user->letterRequests()->create([
            'letter_type' => $data['letter_type'],
            'purpose'     => $data['purpose'],
            'status'      => LetterStatus::Pending,
        ]);
    }

    /**
     * Setujui pengajuan + terbitkan nomor surat.
     * Jika dua admin menyetujui hampir bersamaan dan nomor bentrok, otomatis diulang.
     *
     * @throws LetterRequestException
     */
    public function approve(LetterRequest $letter, User $admin): LetterRequest
    {
        $attempts = 0;

        while (true) {
            try {
                return DB::transaction(fn () => $this->approveLocked($letter->id, $admin));
            } catch (UniqueConstraintViolationException $e) {
                if (++$attempts >= 3) {
                    throw $e;
                }
            }
        }
    }

    /** @throws LetterRequestException */
    public function reject(LetterRequest $letter, User $admin, string $note): LetterRequest
    {
        return DB::transaction(function () use ($letter, $admin, $note) {
            $locked = $this->lockPending($letter->id);

            $locked->update([
                'status'       => LetterStatus::Rejected,
                'admin_note'   => $note,
                'processed_by' => $admin->id,
                'processed_at' => now(),
            ]);

            return $locked;
        });
    }

    private function approveLocked(int $id, User $admin): LetterRequest
    {
        $letter = $this->lockPending($id);
        $now    = now();

        $letter->update([
            'status'        => LetterStatus::Approved,
            'letter_number' => $this->nextLetterNumber($now),
            'admin_note'    => null,
            'processed_by'  => $admin->id,
            'processed_at'  => $now,
        ]);

        return $letter;
    }

    /** Ambil pengajuan dengan kunci baris; pastikan masih berstatus pending. */
    private function lockPending(int $id): LetterRequest
    {
        $letter = LetterRequest::whereKey($id)->lockForUpdate()->firstOrFail();

        if ($letter->status !== LetterStatus::Pending) {
            throw new LetterRequestException('Pengajuan ini sudah diproses sebelumnya.');
        }

        return $letter;
    }

    /** Contoh: 001/RT.01/RW.05/XII/2026 (urutan reset tiap tahun). */
    private function nextLetterNumber(Carbon $date): string
    {
        $last = LetterRequest::query()
            ->whereNotNull('letter_number')
            ->whereYear('processed_at', $date->year)
            ->pluck('letter_number')
            ->map(fn (string $number) => (int) strtok($number, '/'))
            ->max() ?? 0;

        return sprintf(
            '%03d/RT.%s/RW.%s/%s/%d',
            $last + 1,
            config('sira.rt.rt'),
            config('sira.rt.rw'),
            self::ROMAN_MONTHS[$date->month],
            $date->year,
        );
    }
}