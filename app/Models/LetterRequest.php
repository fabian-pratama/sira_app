<?php

namespace App\Models;

use App\Enums\LetterStatus;
use App\Enums\LetterType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LetterRequest extends Model
{
    protected $fillable = [
        'user_id',
        'letter_type',
        'purpose',
        'status',
        'admin_note',
        'letter_number',
        'processed_by',
        'processed_at',
    ];

    protected function casts(): array
    {
        return [
            'letter_type'  => LetterType::class,
            'status'       => LetterStatus::class,
            'processed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function isApproved(): bool
    {
        return $this->status === LetterStatus::Approved;
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', LetterStatus::Pending->value);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', LetterStatus::Approved->value);
    }
}