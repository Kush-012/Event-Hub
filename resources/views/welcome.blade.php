@extends('layouts.app')

@section('title', 'Professional Event Platform')
@section('meta_description', 'EventHub helps organisers launch polished events and attendees discover high-quality experiences.')

@section('content')
<section class="relative overflow-hidden bg-event-cream text-zinc-900">
    <div class="absolute inset-0 bg-[linear-gradient(135deg,rgba(134,216,212,0.36),rgba(252,244,223,0.92)_46%,rgba(254,229,155,0.46))]"></div>

    <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 sm:py-24 lg:px-8">
        <div class="grid gap-12 lg:grid-cols-[1fr_440px] lg:items-center">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-fuchsia-400/30 bg-white/60 px-3 py-1 text-xs font-bold text-fuchsia-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-fuchsia-400"></span>
                    Premium event management
                </span>
                <h1 class="mt-6 max-w-4xl text-5xl font-black tracking-tight text-zinc-950 sm:text-6xl">
                    Launch events that look sharp before the first ticket sells.
                </h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-zinc-600">
                    EventHub brings discovery, booking, operations, and audience confidence into one clean workspace.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-fuchsia-500 px-5 py-3 text-sm font-black text-zinc-950 shadow-lg shadow-fuchsia-500/20 transition hover:-translate-y-0.5 hover:bg-fuchsia-400 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                        Create your account
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-zinc-300/70 bg-white/70 px-5 py-3 text-sm font-bold text-zinc-900 transition hover:-translate-y-0.5 hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-500 focus-visible:ring-offset-2 focus-visible:ring-offset-event-cream">
                        Sign in
                    </a>
                </div>
            </div>

            <div class="rounded-3xl border border-white/70 bg-white/45 p-4 shadow-2xl shadow-fuchsia-900/10 backdrop-blur">
                <div class="rounded-2xl bg-white/90 p-5 text-zinc-950">
                    <div class="flex items-center justify-between border-b border-zinc-100 pb-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-fuchsia-600">Live board</p>
                            <h2 class="mt-1 text-xl font-black tracking-tight">This week</h2>
                        </div>
                        <span class="rounded-full bg-fuchsia-100 px-3 py-1 text-xs font-bold text-fuchsia-700">Healthy</span>
                    </div>
                    <div class="mt-5 grid gap-3">
                        <div class="rounded-2xl border border-zinc-100 bg-zinc-50 p-4">
                            <div class="flex items-center justify-between">
                                <p class="font-bold">Design Systems Summit</p>
                                <p class="text-sm font-black text-fuchsia-600">82%</p>
                            </div>
                            <div class="mt-3 h-2 overflow-hidden rounded-full bg-zinc-200">
                                <div class="h-full w-[82%] rounded-full bg-fuchsia-500"></div>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-zinc-100 bg-zinc-50 p-4">
                            <div class="flex items-center justify-between">
                                <p class="font-bold">Founder Night</p>
                                <p class="text-sm font-black text-violet-600">124 seats</p>
                            </div>
                            <svg class="mt-4 h-10 w-full text-violet-500" viewBox="0 0 240 44" fill="none" aria-hidden="true">
                                <path d="M4 34C28 34 30 12 54 12C78 12 80 28 104 28C130 28 130 7 154 7C179 7 184 31 208 31C222 31 230 22 236 16" stroke="currentColor" stroke-width="5" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="rounded-2xl bg-violet-100 p-4 text-violet-950">
                                <p class="text-2xl font-black">14</p>
                                <p class="mt-1 text-xs font-semibold text-violet-800">Active events</p>
                            </div>
                            <div class="rounded-2xl bg-fuchsia-400 p-4 text-zinc-950">
                                <p class="text-2xl font-black">98%</p>
                                <p class="mt-1 text-xs font-black">Check-in ready</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-event-yellow/30 py-16">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-5 md:grid-cols-3">
            <div class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-card">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-fuchsia-100 text-fuchsia-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M7 12h10M10 17h4" /></svg>
                </span>
                <h2 class="mt-5 text-lg font-black tracking-tight text-zinc-950">Curated discovery</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-500">Clean listings, useful filters, and confident event details for attendees.</p>
            </div>
            <div class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-card">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-100 text-violet-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12M6 12h12" /></svg>
                </span>
                <h2 class="mt-5 text-lg font-black tracking-tight text-zinc-950">Fast publishing</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-500">Organisers can create, edit, and track events from a focused workspace.</p>
            </div>
            <div class="rounded-3xl border border-zinc-200 bg-white p-6 shadow-card">
                <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-event-yellow text-fuchsia-800">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75 10 18.25 19.5 5.75" /></svg>
                </span>
                <h2 class="mt-5 text-lg font-black tracking-tight text-zinc-950">Premium operations</h2>
                <p class="mt-2 text-sm leading-6 text-zinc-500">Bookings, status badges, seat visibility, and role-aware navigation.</p>
            </div>
        </div>
    </div>
</section>
@endsection
