<?php

namespace App\Models;

use App\Enums\ComplaintStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'photo',
        'status',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'status'      => ComplaintStatus::class,
            'resolved_at' => 'datetime',
        ];
    }

    /** Pelapor */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** URL foto lewat route beraut otorisasi (null jika tidak ada foto). */
    protected function photoUrl(): Attribute
    {
        return Attribute::get(
            fn () => $this->photo ? route('complaints.photo', $this) : null
        );
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', ComplaintStatus::Pending->value);
    }

    /** Pengaduan yang belum selesai (widget dashboard admin, Fase 6). */
    public function scopeUnresolved(Builder $query): Builder
    {
        return $query->where('status', '!=', ComplaintStatus::Resolved->value);
    }
}