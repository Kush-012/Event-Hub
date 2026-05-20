<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'event_id',
        'booking_status',
        'booked_at',
        'stripe_session_id',
        'stripe_payment_intent',
        'amount_paid',
        'payment_status',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'amount_paid' => 'integer',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    // ─── Scopes ─────────────────────────────────────────────────────────

    public function scopeConfirmed($query)
    {
        return $query->where('booking_status', 'confirmed');
    }

    public function scopePending($query)
    {
        return $query->where('booking_status', 'pending');
    }

    public function scopeCancelled($query)
    {
        return $query->where('booking_status', 'cancelled');
    }

    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeForEvent($query, int $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    // ─── Accessors ──────────────────────────────────────────────────────

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->booking_status) {
            'confirmed' => 'badge-green',
            'pending' => 'badge-yellow',
            'cancelled' => 'badge-red',
            default => 'badge-indigo',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return ucfirst($this->booking_status);
    }

    public function getFormattedBookedAtAttribute(): string
    {
        return $this->booked_at->format('M d, Y \a\t g:i A');
    }

    // ─── Helpers ────────────────────────────────────────────────────────

    public function isConfirmed(): bool
    {
        return $this->booking_status === 'confirmed';
    }

    public function isPending(): bool
    {
        return $this->booking_status === 'pending';
    }

    public function isCancelled(): bool
    {
        return $this->booking_status === 'cancelled';
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isUnpaid(): bool
    {
        return $this->payment_status === 'unpaid';
    }

    /**
     * Get formatted amount paid (from cents to dollars).
     */
    public function getFormattedAmountPaidAttribute(): string
    {
        if (is_null($this->amount_paid)) {
            return 'Free';
        }
        return '$' . number_format($this->amount_paid / 100, 2);
    }
}
