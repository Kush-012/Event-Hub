@extends('layouts.app')

@php
    $isAuthed = auth()->check();
    $isOrganiser = $isAuthed && auth()->user()->isOrganiser();
    $primaryHref = $isAuthed
        ? ($isOrganiser ? route('organiser.events.create') : route('attendee.events'))
        : route('register');
    $primaryText = $isAuthed
        ? ($isOrganiser ? 'Create an event' : 'Explore events')
        : 'Start free';
@endphp

@section('title', 'About')
@section('meta_description', 'Learn about EventHub, a calm event platform for organisers and attendees.')

@section('content')
<section class="relative overflow-hidden bg-event-cream text-zinc-900">
    <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(134,216,212,0.34),rgba(252,244,223,0.92)_52%,rgba(254,229,155,0.42))]"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20 lg:px-8">
        <div class="max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-fuchsia-400/30 bg-white/60 px-3 py-1 text-xs font-bold text-fuchsia-800">
                <span class="h-1.5 w-1.5 rounded-full bg-fuchsia-400"></span>
                About EventHub
            </span>
            <h1 class="mt-6 text-4xl font-black tracking-tight sm:text-6xl">
                A calmer, sharper way to run and discover events.
            </h1>
            <p class="mt-6 text-lg leading-8 text-zinc-600">
                EventHub is built for organisers who need a polished operating system and attendees who want a confident booking experience. Every screen is designed around clarity, trust, and momentum.
            </p>
            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                <a href="{{ $primaryHref }}" class="inline-flex items-center justify-center rounded-xl bg-fuchsia-500 px-5 py-3 text-sm font-black text-zinc-950 shadow-lg shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                    {{ $primaryText }}
                </a>
                <a href="{{ $isAuthed ? route('dashboard.home') : route('home') }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-300/70 bg-white/70 px-5 py-3 text-sm font-bold text-zinc-900 transition hover:-translate-y-0.5 hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                    Back to home
                </a>
            </div>
        </div>
    </div>
</section>

<section class="bg-event-cream py-12">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            <div class="rounded-3xl border border-white/70 bg-white/70 p-6 shadow-xl shadow-fuchsia-900/5">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-fuchsia-100 text-fuchsia-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 12h10M10 17h4" /></svg>
                </span>
                <h2 class="mt-5 text-lg font-black tracking-tight text-zinc-950">Built for clarity</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-600">Clean event details, visible status, clear pricing, and simple actions keep every workflow easy to understand.</p>
            </div>

            <div class="rounded-3xl border border-white/70 bg-white/70 p-6 shadow-xl shadow-fuchsia-900/5">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" /></svg>
                </span>
                <h2 class="mt-5 text-lg font-black tracking-tight text-zinc-950">Made to publish</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-600">Organisers get focused tools for creating events, managing capacity, reviewing attendees, and tracking performance.</p>
            </div>

            <div class="rounded-3xl border border-white/70 bg-white/70 p-6 shadow-xl shadow-fuchsia-900/5">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-event-yellow text-fuchsia-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10 18.25 19.5 5.75" /></svg>
                </span>
                <h2 class="mt-5 text-lg font-black tracking-tight text-zinc-950">Designed for trust</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-600">Attendees can browse, book, and return to their tickets with the same calm palette and clear actions.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-event-yellow/30 pb-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="overflow-hidden rounded-3xl border border-white/70 bg-white/75 shadow-xl shadow-fuchsia-900/5">
            <div class="grid gap-0 lg:grid-cols-[0.9fr_1.1fr]">
                <div class="border-b border-zinc-200/70 p-8 lg:border-b-0 lg:border-r">
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-fuchsia-700">Our principle</p>
                    <h2 class="mt-4 text-3xl font-black tracking-tight text-zinc-950">Professional software should feel composed.</h2>
                    <p class="mt-4 text-sm leading-7 text-zinc-600">
                        EventHub avoids noisy dashboards and confusing flows. The product keeps the important things close: event health, seats, tickets, attendee status, and the next best action.
                    </p>
                </div>

                <div class="grid gap-4 p-8 sm:grid-cols-3">
                    <div>
                        <p class="text-3xl font-black text-fuchsia-700">01</p>
                        <p class="mt-2 text-sm font-bold text-zinc-950">Discover</p>
                        <p class="mt-1 text-xs leading-5 text-zinc-600">Find relevant events faster.</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-violet-700">02</p>
                        <p class="mt-2 text-sm font-bold text-zinc-950">Book</p>
                        <p class="mt-1 text-xs leading-5 text-zinc-600">Reserve seats with confidence.</p>
                    </div>
                    <div>
                        <p class="text-3xl font-black text-fuchsia-700">03</p>
                        <p class="mt-2 text-sm font-bold text-zinc-950">Operate</p>
                        <p class="mt-1 text-xs leading-5 text-zinc-600">Manage events without clutter.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
