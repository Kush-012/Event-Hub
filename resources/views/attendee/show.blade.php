@extends('layouts.app')
@section('title', $event->title)

@section('content')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
    <a href="{{ route('attendee.events') }}" class="mb-6 inline-flex items-center gap-1 rounded-xl px-2 py-1 text-sm font-semibold text-zinc-600 transition-colors hover:bg-white/60 hover:text-violet-700">
        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Back to Events
    </a>

    <div class="grid grid-cols-1 gap-8 animate-fade-in lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <div class="relative overflow-hidden rounded-2xl border border-white/70 bg-white/50 shadow-xl shadow-fuchsia-900/10">
                <img src="{{ $event->banner_url }}" alt="{{ $event->title }}" class="h-64 w-full object-cover sm:h-80">
                <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/65 via-zinc-950/10 to-transparent"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6">
                    <div class="mb-3 flex flex-wrap gap-2">
                        <span class="badge bg-white/90 text-zinc-800 backdrop-blur-sm">{{ $event->event_type_badge }}</span>
                        <span class="badge bg-violet-500/90 text-white">{{ ucfirst($event->category) }}</span>
                    </div>
                    <h1 class="text-2xl font-extrabold text-white sm:text-3xl">{{ $event->title }}</h1>
                </div>
            </div>

            <div class="card p-6 sm:p-8">
                <h2 class="mb-4 text-xl font-bold text-zinc-950">About This Event</h2>
                <div class="max-w-none leading-relaxed text-zinc-600">
                    {!! nl2br(e($event->description)) !!}
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="card flex items-start gap-4 p-5">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-violet-100">
                        <svg class="h-6 w-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-zinc-950">Date & Time</p>
                        <p class="text-sm text-zinc-500">{{ $event->formatted_date }}</p>
                    </div>
                </div>

                @if($event->venue)
                    <div class="card flex items-start gap-4 p-5">
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-fuchsia-100">
                            <svg class="h-6 w-6 text-fuchsia-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657 13.414 20.9a2 2 0 0 1-2.827 0l-4.244-4.243a8 8 0 1 1 11.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-zinc-950">Venue</p>
                            <p class="text-sm text-zinc-500">{{ $event->venue }}</p>
                        </div>
                    </div>
                @endif

                <div class="card flex items-start gap-4 p-5">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-violet-100">
                        <svg class="h-6 w-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM12 14a7 7 0 0 0-7 7h14a7 7 0 0 0-7-7z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-zinc-950">Organiser</p>
                        <p class="text-sm text-zinc-500">{{ $event->organiser->name }}</p>
                    </div>
                </div>

                <div class="card flex items-start gap-4 p-5">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl bg-event-yellow">
                        <svg class="h-6 w-6 text-fuchsia-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 0 0-2 2v3a2 2 0 1 1 0 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 1 1 0-4V7a2 2 0 0 0-2-2H5z"/></svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-zinc-950">Capacity</p>
                        <p class="text-sm text-zinc-500">{{ $event->total_seats }} total seats</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card sticky top-24 p-6">
                <div class="mb-6 text-center">
                    <p class="mb-1 text-4xl font-extrabold text-zinc-950">{{ $event->formatted_price }}</p>
                    <p class="text-sm text-zinc-500">per ticket</p>
                </div>

                <div class="mb-6">
                    <div class="mb-2 flex items-center justify-between text-sm">
                        <span class="text-zinc-500">Seats available</span>
                        <span class="font-bold {{ $event->available_seats <= 10 ? 'text-rose-600' : 'text-zinc-950' }}">
                            {{ $event->available_seats }} / {{ $event->total_seats }}
                        </span>
                    </div>
                    <div class="h-3 w-full rounded-full bg-event-cream">
                        <div class="h-full rounded-full transition-all duration-700 {{ $event->seats_left_percentage > 50 ? 'bg-gradient-to-r from-fuchsia-400 to-fuchsia-500' : ($event->seats_left_percentage > 20 ? 'bg-gradient-to-r from-event-yellow to-amber-400' : 'bg-gradient-to-r from-rose-400 to-rose-500') }}" style="width: {{ 100 - $event->seats_left_percentage }}%"></div>
                    </div>
                    @if($event->available_seats <= 5 && $event->available_seats > 0)
                        <p class="mt-2 flex items-center gap-1 text-xs font-semibold text-rose-600">
                            <span class="inline-block h-2 w-2 animate-pulse rounded-full bg-rose-500"></span>
                            Only {{ $event->available_seats }} seats left. Book now.
                        </p>
                    @endif
                </div>

                @if($event->is_past)
                    <div class="rounded-xl bg-zinc-100 py-4 text-center">
                        <p class="text-sm font-semibold text-zinc-500">This event has ended</p>
                    </div>
                @elseif($event->is_full)
                    <div class="rounded-xl bg-rose-50 py-4 text-center">
                        <p class="text-sm font-semibold text-rose-600">Sold out</p>
                    </div>
                @elseif($existingBooking)
                    <div class="rounded-xl bg-fuchsia-50 py-4 text-center">
                        <p class="text-sm font-semibold text-fuchsia-700">You've already booked this event</p>
                        <a href="{{ route('attendee.my-bookings') }}" class="mt-1 inline-block text-xs text-violet-600 hover:underline">View My Tickets</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('attendee.event.checkout', $event) }}" x-data="{ loading: false }" @submit="loading = true">
                        @csrf
                        <button type="submit" :disabled="loading" class="btn-coral relative w-full !py-4 text-base" :class="{ 'opacity-75 cursor-not-allowed': loading }">
                            <span x-show="!loading" class="flex items-center justify-center gap-2">
                                @if($event->price > 0)
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3z"/></svg>
                                    Pay {{ $event->formatted_price }} with Stripe
                                @else
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 0 0-2 2v3a2 2 0 1 1 0 4v3a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-3a2 2 0 1 1 0-4V7a2 2 0 0 0-2-2H5z"/></svg>
                                    Book Now - Free
                                @endif
                            </span>
                            <span x-show="loading" class="flex items-center justify-center gap-2">
                                <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                Redirecting to checkout...
                            </span>
                        </button>
                    </form>

                    @if($event->price > 0)
                        <div class="mt-3 flex items-center justify-center gap-2 text-xs text-zinc-400">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2zm10-10V7a4 4 0 0 0-8 0v4h8z"/></svg>
                            Secure payment via Stripe
                        </div>
                    @endif
                @endif

                <div class="mt-4 space-y-2 border-t border-zinc-100 pt-4">
                    <div class="flex items-center gap-2 text-xs text-zinc-500">
                        <svg class="h-4 w-4 text-fuchsia-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 10.586 7.707 9.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Instant confirmation
                    </div>
                    <div class="flex items-center gap-2 text-xs text-zinc-500">
                        <svg class="h-4 w-4 text-fuchsia-500" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16zm3.707-9.293a1 1 0 0 0-1.414-1.414L9 10.586 7.707 9.293a1 1 0 0 0-1.414 1.414l2 2a1 1 0 0 0 1.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Free cancellation before event
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($relatedEvents->count() > 0)
        <div class="mt-16">
            <h2 class="mb-6 text-2xl font-bold text-zinc-950">Similar Events</h2>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                @foreach($relatedEvents as $related)
                    <a href="{{ route('attendee.event.show', $related) }}" class="card group overflow-hidden">
                        <div class="relative h-40 overflow-hidden">
                            <img src="{{ $related->banner_url }}" alt="{{ $related->title }}" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute bottom-2 right-2">
                                <span class="rounded-lg bg-white/90 px-2 py-1 text-xs font-bold">{{ $related->formatted_price }}</span>
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="truncate font-bold text-zinc-950 transition-colors group-hover:text-violet-600">{{ $related->title }}</h3>
                            <p class="mt-1 text-xs text-zinc-500">{{ $related->event_date->format('M d, Y') }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
