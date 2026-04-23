<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'provider',       // 'google' atau 'bps_sso'
        'provider_id',    // ID dari OAuth provider
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Check apakah user login via BPS SSO
     */
    public function isBpsEmployee(): bool
    {
        return $this->provider === 'bps_sso';
    }

    /**
     * Check apakah user login via Google
     */
    public function isGoogleUser(): bool
    {
        return $this->provider === 'google';
    }
}
