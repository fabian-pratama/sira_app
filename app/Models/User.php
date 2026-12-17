<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nik',
        'name',
        'email',
        'phone',
        'address',
        'password',
        'role',
        'is_verified',
        'claimed_at',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'role'          => UserRole::class,
            'is_verified'   => 'boolean',
            'claimed_at'    => 'datetime',
            'last_login_at' => 'datetime',
            'password'      => 'hashed',
        ];
    }

    // ───── Relasi ─────

    public function accountOtps(): HasMany
    {
        return $this->hasMany(AccountOtp::class);
    }

    public function letterRequests(): HasMany
    {
        return $this->hasMany(LetterRequest::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function dues(): HasMany
    {
        return $this->hasMany(Due::class);
    }

    // ───── Helper ─────

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isWarga(): bool
    {
        return $this->role === UserRole::Warga;
    }

    public function isClaimed(): bool
    {
        return $this->claimed_at !== null;
    }

    // ───── Scope ─────

    public function scopeWarga(Builder $query): Builder
    {
        return $query->where('role', UserRole::Warga->value);
    }

    public function scopeClaimed(Builder $query): Builder
    {
        return $query->whereNotNull('claimed_at');
    }

    public function scopeUnclaimed(Builder $query): Builder
    {
        return $query->whereNull('claimed_at');
    }
}