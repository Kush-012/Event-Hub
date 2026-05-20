<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organiser_id',
        'title',
        'description',
        'category',
        'event_type',
        'venue',
        'event_date',
        'event_end_date',
        'total_seats',
        'available_seats',
        'price',
        'banner_image',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'event_end_date' => 'datetime',
            'price' => 'decimal:2',
            'total_seats' => 'integer',
            'available_seats' => 'integer',
        ];
    }

    // ─── Relationships ──────────────────────────────────────────────────

    public function organiser()
    {
        return $this->belongsTo(User::class, 'organiser_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function confirmedBookings()
    {
        return $this->hasMany(Booking::class)->where('booking_status', 'confirmed');
    }

    // ─── Scopes ─────────────────────────────────────────────────────────

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>', Carbon::now());
    }

    public function scopeByCategory($query, ?string $category)
    {
        if ($category && $category !== 'all') {
            return $query->where('category', $category);
        }
        return $query;
    }

    public function scopeByType($query, ?string $type)
    {
        if ($type && $type !== 'all') {
            return $query->where('event_type', $type);
        }
        return $query;
    }

    public function scopeByPriceRange($query, ?string $priceRange)
    {
        if (!$priceRange || $priceRange === 'all') {
            return $query;
        }

        return match ($priceRange) {
            'free' => $query->where('price', 0),
            'under25' => $query->where('price', '>', 0)->where('price', '<=', 25),
            'under50' => $query->where('price', '>', 25)->where('price', '<=', 50),
            'under100' => $query->where('price', '>', 50)->where('price', '<=', 100),
            'above100' => $query->where('price', '>', 100),
            default => $query,
        };
    }

    public function scopeSearch($query, ?string $search)
    {
        if ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('venue', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    public function scopeAvailable($query)
    {
        return $query->where('available_seats', '>', 0);
    }

    // ─── Accessors ──────────────────────────────────────────────────────

    public function getFormattedPriceAttribute(): string
    {
        return $this->price > 0 ? '$' . number_format($this->price, 2) : 'Free';
    }

    public function getFormattedDateAttribute(): string
    {
        $start = $this->event_date->format('M d, Y \a\t g:i A');
        if ($this->event_end_date) {
            $end = $this->event_end_date->format('M d, Y \a\t g:i A');
            return $start . ' — ' . $end;
        }
        return $start;
    }

    public function getSeatsLeftPercentageAttribute(): float
    {
        if ($this->total_seats === 0) {
            return 0;
        }
        return round(($this->available_seats / $this->total_seats) * 100, 1);
    }

    public function getIsFullAttribute(): bool
    {
        return $this->available_seats <= 0;
    }

    public function getIsPastAttribute(): bool
    {
        return $this->event_date->isPast();
    }

    public function getBannerUrlAttribute(): string
    {
        if ($this->banner_image) {
            return asset('storage/' . $this->banner_image);
        }
        return 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=1200&h=630&fit=crop';
    }

    public function getEventTypeBadgeAttribute(): string
    {
        return match ($this->event_type) {
            'online' => '🌐 Online',
            'in-person' => '📍 In-Person',
            'hybrid' => '🔄 Hybrid',
            default => $this->event_type,
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match ($this->category) {
            'workshop' => 'indigo',
            'seminar' => 'coral',
            'hackathon' => 'emerald',
            default => 'gray',
        };
    }

    // ─── Helpers ────────────────────────────────────────────────────────

    public function getRevenue(): float
    {
        return $this->confirmedBookings()->count() * $this->price;
    }
}
