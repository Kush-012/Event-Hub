@extends('layouts.app')

@section('title', 'Browse Events')
@section('meta_description', 'Discover and book curated workshops, seminars, conferences, and community events on EventHub.')

@section('content')
<section class="relative overflow-hidden border-b border-white/70 bg-event-cream">
    <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(134,216,212,0.28),rgba(252,244,223,0.94)_48%,rgba(254,229,155,0.38))]"></div>
    <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16 lg:px-8">
        <div class="grid gap-8 lg:grid-cols-[1fr_360px] lg:items-end">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-violet-200/70 bg-white/65 px-3 py-1 text-xs font-semibold text-violet-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>
                    Curated event discovery
                </span>
                <h1 class="mt-5 max-w-3xl text-4xl font-bold tracking-tight text-zinc-950 sm:text-5xl">
                    Find your next room, stage, workshop, or community.
                </h1>
                <p class="mt-4 max-w-2xl text-base leading-7 text-zinc-600 sm:text-lg">
                    Browse polished event listings with transparent availability, pricing, and attendee-ready details.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-3 rounded-2xl border border-white/70 bg-white/50 p-3 shadow-xl shadow-fuchsia-900/5 backdrop-blur">
                <div class="rounded-xl bg-white/85 p-4 shadow-card">
                    <p class="text-2xl font-bold tracking-tight text-zinc-950">{{ $events->total() }}</p>
                    <p class="mt-1 text-xs font-medium text-zinc-500">Events</p>
                </div>
                <div class="rounded-xl bg-white/85 p-4 shadow-card">
                    <p class="text-2xl font-bold tracking-tight text-violet-600">{{ count($categories) }}</p>
                    <p class="mt-1 text-xs font-medium text-zinc-500">Categories</p>
                </div>
                <div class="rounded-xl bg-white/85 p-4 shadow-card">
                    <svg class="h-7 w-full text-fuchsia-500" viewBox="0 0 120 28" fill="none" aria-hidden="true">
                        <path d="M2 22C15 22 14 8 28 8C41 8 39 18 52 18C65 18 63 5 77 5C91 5 89 16 103 16C111 16 114 10 118 7" stroke="currentColor" stroke-width="3" stroke-linecap="round" />
                    </svg>
                    <p class="mt-2 text-xs font-medium text-zinc-500">Live demand</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ filtering: false }">
    <form method="GET" action="{{ route('attendee.events') }}" @submit="filtering = true" class="rounded-2xl border border-white/70 bg-white/75 p-4 shadow-card backdrop-blur sm:p-5">
        <div class="grid gap-3 lg:grid-cols-[1fr_190px_170px_170px_auto]">
            <label for="event-search" class="relative block">
                <span class="sr-only">Search events</span>
                <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-zinc-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z" />
                </svg>
                <input id="event-search" name="search" type="search" value="{{ request('search') }}" placeholder="Search by title, venue, or organiser" class="h-11 w-full rounded-xl border border-zinc-200/80 bg-event-cream/60 pl-11 pr-4 text-sm text-zinc-900 outline-none transition placeholder:text-zinc-400 focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100">
            </label>

            <label for="filter-category" class="sr-only">Category</label>
            <select id="filter-category" name="category" class="h-11 rounded-xl border border-zinc-200/80 bg-event-cream/60 px-3 text-sm font-medium text-zinc-700 outline-none transition focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100">
                <option value="all">All categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                @endforeach
            </select>

            <label for="filter-type" class="sr-only">Event type</label>
            <select id="filter-type" name="type" class="h-11 rounded-xl border border-zinc-200/80 bg-event-cream/60 px-3 text-sm font-medium text-zinc-700 outline-none transition focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100">
                <option value="all">All types</option>
                <option value="online" {{ request('type') === 'online' ? 'selected' : '' }}>Online</option>
                <option value="in-person" {{ request('type') === 'in-person' ? 'selected' : '' }}>In-person</option>
                <option value="hybrid" {{ request('type') === 'hybrid' ? 'selected' : '' }}>Hybrid</option>
            </select>

            <label for="filter-price" class="sr-only">Price range</label>
            <select id="filter-price" name="price_range" class="h-11 rounded-xl border border-zinc-200/80 bg-event-cream/60 px-3 text-sm font-medium text-zinc-700 outline-none transition focus:border-violet-400 focus:bg-white focus:ring-4 focus:ring-violet-100">
                <option value="all">Any price</option>
                <option value="free" {{ request('price_range') === 'free' ? 'selected' : '' }}>Free</option>
                <option value="under25" {{ request('price_range') === 'under25' ? 'selected' : '' }}>Under $25</option>
                <option value="under50" {{ request('price_range') === 'under50' ? 'selected' : '' }}>$25 - $50</option>
                <option value="under100" {{ request('price_range') === 'under100' ? 'selected' : '' }}>$50 - $100</option>
                <option value="above100" {{ request('price_range') === 'above100' ? 'selected' : '' }}>$100+</option>
            </select>

            <button type="submit" :disabled="filtering" class="relative inline-flex h-11 items-center justify-center gap-2 overflow-hidden rounded-xl bg-fuchsia-500 px-5 text-sm font-bold text-zinc-950 shadow-sm shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 disabled:cursor-wait">
                <span x-cloak x-show="filtering" class="absolute inset-0 animate-shimmer bg-[linear-gradient(110deg,transparent,rgba(255,255,255,.28),transparent)] bg-[length:200%_100%]"></span>
                <svg class="relative h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M6 12h12M10 19h4" />
                </svg>
                <span class="relative" x-text="filtering ? 'Filtering...' : 'Apply'">Apply</span>
            </button>
        </div>
    </form>

    <div class="mt-8 flex flex-col gap-3 border-b border-white/70 pb-5 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-zinc-500">
            Showing <span class="font-semibold text-zinc-950">{{ $events->total() }}</span> {{ Str::plural('event', $events->total()) }}
        </p>

        @if(request()->hasAny(['search', 'category', 'type', 'price_range']))
            <a href="{{ route('attendee.events') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-600 transition hover:text-violet-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
                Clear filters
            </a>
        @endif
    </div>

    @if($events->count() > 0)
        <div class="mt-6 grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach($events as $event)
                @php
                    $seatsTaken = max(0, 100 - $event->seats_left_percentage);
                    $seatTone = $event->is_full ? 'bg-rose-500' : ($event->available_seats <= 10 ? 'bg-amber-400' : 'bg-fuchsia-500');
                @endphp

                <a href="{{ route('attendee.event.show', $event) }}"
                   id="event-card-{{ $event->id }}"
                   class="group overflow-hidden rounded-2xl border border-white/70 bg-white/85 shadow-card transition duration-300 hover:-translate-y-1 hover:border-violet-200 hover:bg-white hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2">
                    <div class="relative aspect-[16/9] overflow-hidden bg-zinc-100">
                        <img src="{{ $event->banner_url }}" alt="{{ $event->title }} event banner" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-zinc-950/55 via-zinc-950/5 to-transparent"></div>

                        <div class="absolute left-3 top-3 flex flex-wrap gap-2">
                            <span class="rounded-full border border-white/25 bg-white/20 px-3 py-1 text-xs font-semibold text-white shadow-sm backdrop-blur-md">{{ ucfirst($event->category) }}</span>
                            <span class="rounded-full border border-white/25 bg-white/20 px-3 py-1 text-xs font-semibold text-white shadow-sm backdrop-blur-md">{{ $event->event_type_badge }}</span>
                        </div>

                        <div class="absolute right-3 top-3">
                            @if($event->is_full)
                                <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-bold text-rose-700 shadow-sm ring-1 ring-inset ring-rose-200">Sold out</span>
                            @elseif($event->available_seats <= 5)
                                <span class="rounded-full bg-white/90 px-3 py-1 text-xs font-bold text-rose-700 shadow-sm backdrop-blur">Only {{ $event->available_seats }} left</span>
                            @else
                                <span class="rounded-full bg-fuchsia-100 px-3 py-1 text-xs font-bold text-fuchsia-700 shadow-sm ring-1 ring-inset ring-fuchsia-200">Confirmed</span>
                            @endif
                        </div>

                        <div class="absolute bottom-3 right-3 rounded-xl border border-white/60 bg-white/95 px-3 py-1.5 text-sm font-bold text-zinc-950 shadow-sm backdrop-blur">
                            {{ $event->price > 0 ? $event->formatted_price : 'Free' }}
                        </div>
                    </div>

                    <div class="p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="min-w-0">
                                <h2 class="truncate text-base font-bold tracking-tight text-zinc-950 transition group-hover:text-violet-600">{{ $event->title }}</h2>
                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-zinc-500">{{ Str::limit($event->description, 112) }}</p>
                            </div>
                        </div>

                        <div class="mt-5 grid gap-3 text-sm text-zinc-600">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-violet-100 text-violet-600">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3.75 8.25h16.5M5.25 5.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25A2.25 2.25 0 0 1 18.75 21H5.25A2.25 2.25 0 0 1 3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25Z" />
                                    </svg>
                                </span>
                                <span class="font-medium">{{ $event->event_date->format('M d, Y') }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-event-yellow text-fuchsia-700">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0" />
                                    </svg>
                                </span>
                                <span class="truncate font-medium">{{ $event->organiser->name }}</span>
                            </div>
                        </div>

                        <div class="mt-5 border-t border-zinc-100 pt-4">
                            <div class="mb-2 flex items-center justify-between text-xs">
                                <span class="font-medium text-zinc-500">Seat capacity</span>
                                <span class="font-bold {{ $event->is_full || $event->available_seats <= 10 ? 'text-rose-600' : 'text-zinc-700' }}">{{ $event->available_seats }}/{{ $event->total_seats }} left</span>
                            </div>
                            <div class="h-1.5 overflow-hidden rounded-full bg-event-cream" aria-hidden="true">
                                <div class="h-full rounded-full {{ $seatTone }}" style="width: {{ $seatsTaken }}%"></div>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $events->links() }}
        </div>
    @else
        <div class="mt-10 flex min-h-[390px] flex-col items-center justify-center rounded-3xl border border-dashed border-violet-200/80 bg-white/75 px-6 py-16 text-center shadow-card backdrop-blur">
            <div class="relative">
                <div class="absolute inset-0 rounded-full bg-violet-100 blur-2xl"></div>
                <svg class="relative h-24 w-24 text-zinc-300" viewBox="0 0 96 96" fill="none" aria-hidden="true">
                    <rect x="18" y="22" width="60" height="48" rx="14" stroke="currentColor" stroke-width="3" stroke-dasharray="6 6" />
                    <path d="M32 55l10-10 9 8 13-17" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="37" cy="38" r="5" fill="currentColor" opacity=".45" />
                    <path d="M35 78h26" stroke="currentColor" stroke-width="3" stroke-linecap="round" opacity=".45" />
                </svg>
            </div>
            <h2 class="mt-6 text-xl font-bold tracking-tight text-zinc-950">No events match these filters</h2>
            <p class="mt-2 max-w-md text-sm leading-6 text-zinc-500">
                Try widening your search, changing the category, or returning to the full EventHub catalog.
            </p>
            <a href="{{ route('attendee.events') }}" class="mt-7 inline-flex items-center justify-center gap-2 rounded-xl bg-fuchsia-500 px-5 py-3 text-sm font-bold text-zinc-950 shadow-sm shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.02 9.35h4.99M2.99 19.64v-4.99m0 0h4.99m-4.99 0 3.18 3.18a8.25 8.25 0 0 0 13.8-3.7M4.03 9.87a8.25 8.25 0 0 1 13.8-3.7l3.18 3.18" />
                </svg>
                Reset filters
            </a>
        </div>
    @endif
</section>
@endsection
