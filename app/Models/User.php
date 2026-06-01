<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'role',
        'vip_started_at',
        'vip_expires_at',
        'is_banned',
        'ban_reason',
        'banned_until',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'vip_started_at' => 'datetime',
            'vip_expires_at' => 'datetime',
            'is_banned' => 'boolean',
            'banned_until' => 'datetime',
        ];
    }

    public function isVip(): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        if ($this->role === 'vip' && $this->vip_expires_at !== null) {
            return $this->vip_expires_at->isFuture();
        }

        return false;
    }

    public function isBanned(): bool
    {
        if (! $this->is_banned) {
            return false;
        }

        if ($this->banned_until !== null && $this->banned_until->isPast()) {
            return false;
        }

        return true;
    }
}
