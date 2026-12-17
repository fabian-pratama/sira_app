<?php

namespace App\Models;

use App\Enums\DueStatus;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property string $month_year
 * @property int $amount
 * @property DueStatus $status
 * @property \Illuminate\Support\Carbon|null $payment_date
 * @property int|null $recorded_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read User $user
 * @property-read User|null $recorder
 * @property-read string $period_label
 */
class Due extends Model
{
    protected $fillable = [
        'user_id',
        'month_year',
        'amount',
        'status',
        'payment_date',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount'       => 'integer',
            'status'       => DueStatus::class,
            'payment_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    protected function periodLabel(): Attribute
    {
        return Attribute::get(
            fn () => Carbon::createFromFormat('!Y-m', $this->month_year)->translatedFormat('F Y')
        );
    }

    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', DueStatus::Paid->value);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('status', DueStatus::Unpaid->value);
    }
}