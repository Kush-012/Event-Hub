@extends('layouts.app')
@section('title', 'My Tickets')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 animate-fade-in">
        <h1 class="text-3xl font-bold text-gray-900">My Tickets</h1>
        <p class="mt-1 text-gray-500">All your event bookings in one place.</p>
    </div>

    @if($bookings->count() > 0)
        <div class="space-y-4 animate-slide-up">
            @foreach($bookings as $booking)
                <div class="card p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4 hover:border-violet-200 transition-all">
                    {{-- Event Image --}}
                    <a href="{{ route('attendee.event.show', $booking->event) }}" class="flex-shrink-0">
                        <img src="{{ $booking->event->banner_url }}" alt="{{ $booking->event->title }}"
                             class="w-full sm:w-32 h-24 sm:h-20 object-cover rounded-xl shadow-sm hover:shadow-md transition-shadow">
                    </a>

                    {{-- Event Info --}}
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('attendee.event.show', $booking->event) }}"
                           class="text-lg font-bold text-gray-900 hover:text-violet-600 transition-colors truncate block">
                            {{ $booking->event->title }}
                        </a>
                        <div class="flex flex-wrap items-center gap-3 mt-1 text-sm text-gray-500">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $booking->event->event_date->format('M d, Y') }}
                            </span>
                            @if($booking->event->venue)
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                                    {{ Str::limit($booking->event->venue, 30) }}
                                </span>
                            @endif
                            <span class="font-semibold {{ $booking->event->price > 0 ? 'text-gray-900' : 'text-fuchsia-600' }}">
                                {{ $booking->event->formatted_price }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Booking #{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }} · {{ $booking->formatted_booked_at }}</p>
                    </div>

                    {{-- Status --}}
                    <div class="flex items-center gap-3 flex-shrink-0">
                        <span class="{{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $bookings->links() }}
        </div>
    @else
        <div class="card p-12 text-center animate-fade-in">
            <div class="text-5xl mb-4">🎟️</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No Bookings Yet</h3>
            <p class="text-gray-500 mb-6">Explore events and book your first ticket!</p>
            <a href="{{ route('attendee.events') }}" class="btn-primary">Browse Events</a>
        </div>
    @endif
</div>
@endsection
