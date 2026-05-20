@extends('layouts.app')

@php
    $user = auth()->user();
    $isOrganiser = $user->isOrganiser();
    $firstName = Str::before($user->name, ' ');

    $primaryHref = $isOrganiser ? route('organiser.events.create') : route('attendee.events');
    $secondaryHref = $isOrganiser ? route('organiser.dashboard') : route('attendee.my-bookings');
    $primaryText = $isOrganiser ? 'Create event' : 'Explore events';
    $secondaryText = $isOrganiser ? 'Dashboard' : 'My tickets';

    $steps = $isOrganiser
        ? [
            ['title' => 'Build', 'body' => 'Add event details.'],
            ['title' => 'Publish', 'body' => 'Go live with a polished listing.'],
            ['title' => 'Track', 'body' => 'Watch seats, revenue, and attendees.'],
        ]
        : [
            ['title' => 'Find', 'body' => 'Browse curated events.'],
            ['title' => 'Book', 'body' => 'Reserve your seat securely.'],
            ['title' => 'Attend', 'body' => 'Keep tickets ready.'],
        ];

    $featureCards = $isOrganiser
        ? [
            ['label' => 'Capacity', 'value' => 'Live seats'],
            ['label' => 'Bookings', 'value' => 'Confirmed'],
            ['label' => 'Revenue', 'value' => 'Tracked'],
        ]
        : [
            ['label' => 'Discovery', 'value' => 'Filtered'],
            ['label' => 'Tickets', 'value' => 'Saved'],
            ['label' => 'Status', 'value' => 'Clear'],
        ];
@endphp

@section('title', 'Home')
@section('meta_description', 'Your EventHub home.')

@section('content')
<section class="relative overflow-hidden bg-event-cream text-zinc-900">
    <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(134,216,212,0.34),rgba(252,244,223,0.94)_48%,rgba(254,229,155,0.42))]"></div>
    <div class="absolute inset-0 bg-[linear-gradient(rgba(120,113,108,.06)_1px,transparent_1px),linear-gradient(90deg,rgba(120,113,108,.06)_1px,transparent_1px)] bg-[size:72px_72px]"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="grid gap-10 lg:grid-cols-[1fr_420px] lg:items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-fuchsia-400/30 bg-white/60 px-3 py-1 text-xs font-bold uppercase tracking-[0.18em] text-fuchsia-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-fuchsia-400"></span>
                    {{ $isOrganiser ? 'Organiser home' : 'Attendee home' }}
                </span>

                <h1 class="mt-6 max-w-3xl text-4xl font-black tracking-tight sm:text-6xl">
                    {{ $isOrganiser ? 'Run events without the noise.' : 'Find, book, and keep moving.' }}
                </h1>

                <p class="mt-5 max-w-xl text-base leading-7 text-zinc-600 sm:text-lg">
                    Hi {{ $firstName }}. {{ $isOrganiser ? 'Create events, track demand, and manage attendees from one focused workspace.' : 'Discover events, reserve seats, and keep your tickets close.' }}
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $primaryHref }}" class="inline-flex items-center justify-center rounded-xl bg-fuchsia-500 px-5 py-3 text-sm font-black text-zinc-950 shadow-lg shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                        {{ $primaryText }}
                    </a>
                    <a href="{{ $secondaryHref }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-300/70 bg-white/70 px-5 py-3 text-sm font-bold text-zinc-900 transition hover:-translate-y-0.5 hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                        {{ $secondaryText }}
                    </a>
                    <a href="{{ route('about') }}" class="inline-flex items-center justify-center rounded-xl px-5 py-3 text-sm font-bold text-zinc-600 transition hover:bg-white/60 hover:text-zinc-950 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                        About
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-white/70 bg-white/45 p-4 shadow-2xl shadow-fuchsia-900/10 backdrop-blur">
                <div class="rounded-2xl border border-white/70 bg-white/85 p-5">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-black uppercase tracking-[0.16em] text-fuchsia-700">Now</p>
                            <h2 class="mt-1 text-xl font-black tracking-tight text-zinc-950">{{ $isOrganiser ? 'Event pulse' : 'Plan pulse' }}</h2>
                        </div>
                        <span class="rounded-full border border-fuchsia-300/50 bg-fuchsia-100 px-3 py-1 text-xs font-bold capitalize text-fuchsia-800">{{ $user->role }}</span>
                    </div>

                    <div class="mt-6 h-2 overflow-hidden rounded-full bg-zinc-200/80">
                        <div class="h-full {{ $isOrganiser ? 'w-[84%]' : 'w-[72%]' }} rounded-full bg-fuchsia-400"></div>
                    </div>

                    <div class="mt-5 grid grid-cols-3 gap-3">
                        @foreach($featureCards as $card)
                            <div class="rounded-2xl border border-zinc-200 bg-event-cream/70 p-4">
                                <p class="text-sm font-black text-zinc-950">{{ $card['value'] }}</p>
                                <p class="mt-1 text-xs font-semibold text-zinc-500">{{ $card['label'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <svg class="mt-6 h-14 w-full text-violet-500" viewBox="0 0 260 52" fill="none" aria-hidden="true">
                        <path d="M4 40C31 40 32 15 58 15C84 15 85 33 111 33C138 33 139 8 165 8C192 8 196 36 223 36C238 36 248 25 256 18" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-event-cream py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
            <div>
                <p class="text-sm font-black uppercase tracking-[0.18em] text-fuchsia-700">How it works</p>
                <h2 class="mt-2 text-3xl font-black tracking-tight text-zinc-950">One simple chain.</h2>
            </div>
            <p class="max-w-sm text-sm leading-6 text-zinc-600">{{ $isOrganiser ? 'Move from idea to live operations.' : 'Move from discovery to confirmed plans.' }}</p>
        </div>

        <div class="relative grid gap-5 md:grid-cols-3">
            <div class="absolute left-[16%] right-[16%] top-9 hidden h-px bg-gradient-to-r from-transparent via-violet-400/60 to-transparent md:block"></div>
            @foreach($steps as $index => $step)
                <div class="relative rounded-3xl border border-white/70 bg-white/70 p-6 shadow-xl shadow-fuchsia-900/5 transition hover:-translate-y-1 hover:border-fuchsia-300/60 hover:bg-white">
                    <div class="mb-5 inline-flex h-14 w-14 items-center justify-center rounded-2xl border border-fuchsia-300/50 bg-fuchsia-100 text-lg font-black text-fuchsia-800">
                        {{ $index + 1 }}
                    </div>
                    <h3 class="text-xl font-black tracking-tight text-zinc-950">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $step['body'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="bg-event-yellow/30 pb-16 pt-4">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 lg:grid-cols-[1fr_1fr]">
            <div class="rounded-3xl border border-white/70 bg-white/75 p-8 shadow-xl shadow-fuchsia-900/5">
                <p class="text-sm font-black uppercase tracking-[0.18em] text-fuchsia-700">Next action</p>
                <h2 class="mt-4 text-3xl font-black tracking-tight text-zinc-950">{{ $isOrganiser ? 'Ready to publish?' : 'Ready to browse?' }}</h2>
                <p class="mt-3 text-sm leading-6 text-zinc-600">{{ $isOrganiser ? 'Start a new listing or review live performance.' : 'Explore the catalog or view your tickets.' }}</p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ $primaryHref }}" class="inline-flex items-center justify-center rounded-xl bg-fuchsia-500 px-5 py-3 text-sm font-black text-zinc-950 transition hover:-translate-y-0.5 hover:bg-fuchsia-400">{{ $primaryText }}</a>
                    <a href="{{ $secondaryHref }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-300/70 bg-white/80 px-5 py-3 text-sm font-bold text-zinc-900 transition hover:-translate-y-0.5 hover:bg-white">{{ $secondaryText }}</a>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="rounded-3xl border border-white/70 bg-white/70 p-6">
                    <p class="text-sm font-black text-violet-700">{{ $isOrganiser ? 'Control' : 'Confidence' }}</p>
                    <h3 class="mt-3 text-xl font-black text-zinc-950">{{ $isOrganiser ? 'Manage capacity.' : 'Know the details.' }}</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">{{ $isOrganiser ? 'Seats, bookings, and attendee status stay visible.' : 'Price, venue, organiser, and status stay clear.' }}</p>
                </div>
                <div class="rounded-3xl border border-white/70 bg-white/70 p-6">
                    <p class="text-sm font-black text-fuchsia-700">Consistency</p>
                    <h3 class="mt-3 text-xl font-black text-zinc-950">One pro theme.</h3>
                    <p class="mt-2 text-sm leading-6 text-zinc-600">Cream surfaces, aqua details, coral actions, soft yellow panels, and focused cards.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
