<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'EventHub - discover, create, and book remarkable events.')">
    <meta name="theme-color" content="#FB8B67">
    <title>@yield('title', 'EventHub') - EventHub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="relative min-h-full bg-event-cream font-sans text-zinc-900 selection:bg-violet-200 selection:text-zinc-900">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[80] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-violet-700 focus:shadow-lg focus:ring-2 focus:ring-violet-500">
        Skip to content
    </a>

    <!-- Subtle palette wash for the top of the page -->
    <div class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[500px] overflow-hidden bg-[linear-gradient(135deg,rgba(134,216,212,0.28),rgba(252,244,223,0.75)_45%,rgba(254,229,155,0.34))]">
        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-b from-transparent to-event-cream"></div>
    </div>

    <div class="flex min-h-screen flex-col">
        @include('partials.navbar')

        @if(session('success'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 4500)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-3"
                 class="fixed bottom-5 right-5 z-[70] w-[calc(100%-2.5rem)] max-w-sm"
                 role="status"
                 aria-live="polite">
                <div class="flex items-start gap-3 rounded-2xl border border-zinc-200 bg-white/95 p-4 shadow-toast backdrop-blur">
                    <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </span>
                    <p class="flex-1 text-sm font-medium leading-6 text-zinc-700">{{ session('success') }}</p>
                    <button type="button" @click="show = false" class="rounded-md p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2" aria-label="Dismiss notification">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div x-data="{ show: true }"
                 x-show="show"
                 x-init="setTimeout(() => show = false, 5000)"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-3"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-3"
                 class="fixed bottom-5 right-5 z-[70] w-[calc(100%-2.5rem)] max-w-sm"
                 role="alert"
                 aria-live="assertive">
                <div class="flex items-start gap-3 rounded-2xl border border-rose-100 bg-white/95 p-4 shadow-toast backdrop-blur">
                    <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-rose-100 text-rose-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                        </svg>
                    </span>
                    <p class="flex-1 text-sm font-medium leading-6 text-zinc-700">{{ session('error') }}</p>
                    <button type="button" @click="show = false" class="rounded-md p-1 text-zinc-400 transition hover:bg-zinc-100 hover:text-zinc-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500 focus-visible:ring-offset-2" aria-label="Dismiss notification">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        @endif

        <main id="main-content" class="flex-1 pt-24">
            @yield('content')
        </main>

        <footer class="border-t border-white/70 bg-white/55 text-zinc-600 backdrop-blur" role="contentinfo">
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid gap-8 md:grid-cols-[1.2fr_1fr_1fr] md:items-start">
                    <div>
                        <a href="{{ auth()->check() ? route('dashboard.home') : route('home') }}" class="inline-flex items-center gap-3 rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-400 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                            <span class="relative inline-flex h-10 w-10 items-center justify-center overflow-hidden rounded-2xl bg-violet-800 text-sm font-black text-white ring-1 ring-white/10">
                                <span class="absolute -right-3 -top-3 h-7 w-7 rounded-full bg-fuchsia-400"></span>
                                <span class="absolute -bottom-4 left-1 h-8 w-8 rounded-full bg-violet-500/80"></span>
                                <span class="relative">EH</span>
                            </span>
                            <span class="text-base font-black tracking-tight text-zinc-900">EventHub</span>
                        </a>
                        <p class="mt-4 max-w-sm text-sm leading-6 text-zinc-500">
                            A premium event workspace for discovery, ticketing, operations, and audience growth.
                        </p>
                    </div>

                    <nav aria-label="Footer product links">
                        <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-violet-600">Product</h2>
                        <div class="mt-4 grid gap-3 text-sm">
                            @auth
                                <a href="{{ route('dashboard.home') }}" class="text-zinc-500 transition hover:text-zinc-900">Home</a>
                                <a href="{{ route('about') }}" class="text-zinc-500 transition hover:text-zinc-900">About</a>
                                @if(auth()->user()->isOrganiser())
                                    <a href="{{ route('organiser.dashboard') }}" class="text-zinc-500 transition hover:text-zinc-900">Dashboard</a>
                                    <a href="{{ route('organiser.events') }}" class="text-zinc-500 transition hover:text-zinc-900">Events</a>
                                @else
                                    <a href="{{ route('attendee.events') }}" class="text-zinc-500 transition hover:text-zinc-900">Browse events</a>
                                    <a href="{{ route('attendee.my-bookings') }}" class="text-zinc-500 transition hover:text-zinc-900">My tickets</a>
                                @endif
                            @else
                                <a href="{{ route('home') }}" class="text-zinc-500 transition hover:text-zinc-900">Home</a>
                                <a href="{{ route('about') }}" class="text-zinc-500 transition hover:text-zinc-900">About</a>
                                <a href="{{ route('login') }}" class="text-zinc-500 transition hover:text-zinc-900">Sign in</a>
                                <a href="{{ route('register') }}" class="text-zinc-500 transition hover:text-zinc-900">Create account</a>
                            @endauth
                        </div>
                    </nav>

                    <div>
                        <h2 class="text-xs font-bold uppercase tracking-[0.14em] text-violet-600">Status</h2>
                        <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-3 py-1.5 text-xs font-bold text-violet-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>
                            Platform operational
                        </div>
                        <p class="mt-5 text-xs text-zinc-400">&copy; {{ date('Y') }} EventHub. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
