<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // ─── JWT Methods ────────────────────────────────────────────────────

    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims(): array
    {
        return [
            'role' => $this->role,
            'name' => $this->name,
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────────

    public function events()
    {
        return $this->hasMany(Event::class, 'organiser_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // ─── Scopes ─────────────────────────────────────────────────────────

    public function scopeOrganisers($query)
    {
        return $query->where('role', 'organiser');
    }

    public function scopeAttendees($query)
    {
        return $query->where('role', 'attendee');
    }

    // ─── Accessors ──────────────────────────────────────────────────────

    public function isOrganiser(): bool
    {
        return $this->role === 'organiser';
    }

    public function isAttendee(): bool
    {
        return $this->role === 'attendee';
    }
}
