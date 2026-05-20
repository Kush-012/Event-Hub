@php
    $homeRoute = auth()->check() ? route('dashboard.home') : route('home');

    $linkBase = 'inline-flex items-center rounded-xl px-3.5 py-2 text-sm font-semibold transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#8ec5ff] focus-visible:ring-offset-2 focus-visible:ring-offset-[#2f3b4a]';
    $linkIdle = 'text-zinc-200/90 hover:bg-white/10 hover:text-white';
    $linkActive = 'bg-white/20 text-[#8ec5ff] shadow-sm ring-1 ring-white/10';
@endphp

<header class="fixed inset-x-0 top-3 z-50 px-3 sm:top-4 sm:px-4" x-data="{ mobileMenu: false, profileOpen: false }">
    <nav class="mx-auto max-w-7xl overflow-visible rounded-2xl border border-white/15 bg-[#2f3b4a]/90 shadow-xl shadow-slate-950/20 backdrop-blur-xl" aria-label="Main navigation">
        <div class="flex h-16 items-center justify-between gap-4 px-4 sm:px-5 lg:px-6">
            <a href="{{ $homeRoute }}" class="inline-flex shrink-0 items-center gap-3 rounded-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-400 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                <span class="relative inline-flex h-10 w-10 items-center justify-center overflow-hidden rounded-2xl bg-violet-800 text-sm font-black text-white shadow-sm ring-1 ring-violet-900/10">
                    <span class="absolute -right-3 -top-3 h-7 w-7 rounded-full bg-fuchsia-400"></span>
                    <span class="absolute -bottom-4 left-1 h-8 w-8 rounded-full bg-violet-500/80"></span>
                    <span class="relative">EH</span>
                </span>
                <span class="leading-none">
                    <span class="block text-lg font-black tracking-tight text-white">EventHub</span>
                    <span class="hidden text-[10px] font-semibold uppercase tracking-[0.22em] text-[#8ec5ff] sm:block">Events OS</span>
                </span>
            </a>

            <div class="hidden items-center gap-1 md:flex">
                @auth
                    <a href="{{ route('dashboard.home') }}" class="{{ $linkBase }} {{ request()->routeIs('dashboard.home') ? $linkActive : $linkIdle }}">Home</a>
                    @if(auth()->user()->isOrganiser())
                        <a href="{{ route('organiser.dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('organiser.dashboard') ? $linkActive : $linkIdle }}">Dashboard</a>
                        <a href="{{ route('organiser.events') }}" class="{{ $linkBase }} {{ request()->routeIs('organiser.events*') ? $linkActive : $linkIdle }}">Events</a>
                        <a href="{{ route('organiser.events.create') }}" class="{{ $linkBase }} {{ request()->routeIs('organiser.events.create') ? $linkActive : $linkIdle }}">Create</a>
                    @else
                        <a href="{{ route('attendee.events') }}" class="{{ $linkBase }} {{ request()->routeIs('attendee.events') || request()->routeIs('attendee.event.show') ? $linkActive : $linkIdle }}">Explore</a>
                        <a href="{{ route('attendee.my-bookings') }}" class="{{ $linkBase }} {{ request()->routeIs('attendee.my-bookings') ? $linkActive : $linkIdle }}">Tickets</a>
                    @endif
                    <a href="{{ route('about') }}" class="{{ $linkBase }} {{ request()->routeIs('about') ? $linkActive : $linkIdle }}">About</a>
                @else
                    <a href="{{ route('home') }}" class="{{ $linkBase }} {{ request()->routeIs('home') ? $linkActive : $linkIdle }}">Home</a>
                    <a href="{{ route('about') }}" class="{{ $linkBase }} {{ request()->routeIs('about') ? $linkActive : $linkIdle }}">About</a>
                @endauth
            </div>

            <div class="flex items-center justify-end gap-2">
                @auth
                    <div class="relative z-[70]">
                        <button type="button"
                                id="user-menu-button"
                                @click="profileOpen = !profileOpen"
                                @keydown.escape.window="profileOpen = false"
                                :aria-expanded="profileOpen.toString()"
                                aria-haspopup="menu"
                                class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/10 py-1 pl-3 pr-1.5 text-white shadow-sm transition hover:bg-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#8ec5ff] focus-visible:ring-offset-2 focus-visible:ring-offset-[#2f3b4a]">
                            <span class="hidden max-w-36 truncate text-sm font-semibold sm:inline">{{ auth()->user()->name }}</span>
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#3988f7] text-xs font-black text-white ring-2 ring-white/10">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                            <svg class="h-4 w-4 text-zinc-300 transition" :class="{ 'rotate-180': profileOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
                            </svg>
                        </button>

                        <div x-cloak
                             x-show="profileOpen"
                             @click.outside="profileOpen = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-100"
                             x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                             x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                             class="absolute right-0 z-[80] mt-3 w-64 origin-top-right overflow-hidden rounded-2xl border border-white/70 bg-white shadow-xl shadow-slate-950/20"
                             role="menu"
                             aria-labelledby="user-menu-button">
                            <div class="border-b border-zinc-100 px-4 py-4">
                                <p class="truncate text-sm font-bold text-zinc-900">{{ auth()->user()->name }}</p>
                                <p class="mt-1 truncate text-xs text-zinc-500">{{ auth()->user()->email }}</p>
                                <span class="mt-3 inline-flex rounded-full bg-violet-50 px-2.5 py-1 text-xs font-bold capitalize text-violet-700 ring-1 ring-inset ring-violet-200">
                                    {{ auth()->user()->role }}
                                </span>
                            </div>
                            <div class="p-1.5">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" role="menuitem" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm font-semibold text-zinc-600 transition hover:bg-zinc-50 hover:text-zinc-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-violet-500">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden rounded-xl px-3.5 py-2 text-sm font-semibold text-zinc-200/90 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#8ec5ff] focus-visible:ring-offset-2 focus-visible:ring-offset-[#2f3b4a] sm:inline-flex">Sign in</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center rounded-xl bg-[#3988f7] px-4 py-2 text-sm font-black text-white shadow-sm shadow-slate-950/10 transition hover:-translate-y-0.5 hover:bg-[#58a0ff] hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#8ec5ff] focus-visible:ring-offset-2 focus-visible:ring-offset-[#2f3b4a]">Get started</a>
                @endauth

                <button type="button"
                        @click="mobileMenu = !mobileMenu"
                        :aria-expanded="mobileMenu.toString()"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-zinc-200 transition hover:bg-white/10 hover:text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#8ec5ff] focus-visible:ring-offset-2 focus-visible:ring-offset-[#2f3b4a] md:hidden"
                        aria-label="Toggle navigation">
                    <svg x-show="!mobileMenu" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg x-cloak x-show="mobileMenu" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-cloak
             x-show="mobileMenu"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="border-t border-white/10 bg-[#2f3b4a]/95 px-3 pb-3 pt-2 backdrop-blur-xl md:hidden">
            <div class="grid gap-1">
                @auth
                    <a href="{{ route('dashboard.home') }}" class="{{ $linkBase }} {{ request()->routeIs('dashboard.home') ? $linkActive : $linkIdle }}">Home</a>
                    @if(auth()->user()->isOrganiser())
                        <a href="{{ route('organiser.dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('organiser.dashboard') ? $linkActive : $linkIdle }}">Dashboard</a>
                        <a href="{{ route('organiser.events') }}" class="{{ $linkBase }} {{ request()->routeIs('organiser.events*') ? $linkActive : $linkIdle }}">Events</a>
                        <a href="{{ route('organiser.events.create') }}" class="{{ $linkBase }} {{ request()->routeIs('organiser.events.create') ? $linkActive : $linkIdle }}">Create</a>
                    @else
                        <a href="{{ route('attendee.events') }}" class="{{ $linkBase }} {{ request()->routeIs('attendee.events') || request()->routeIs('attendee.event.show') ? $linkActive : $linkIdle }}">Explore</a>
                        <a href="{{ route('attendee.my-bookings') }}" class="{{ $linkBase }} {{ request()->routeIs('attendee.my-bookings') ? $linkActive : $linkIdle }}">Tickets</a>
                    @endif
                    <a href="{{ route('about') }}" class="{{ $linkBase }} {{ request()->routeIs('about') ? $linkActive : $linkIdle }}">About</a>
                @else
                    <a href="{{ route('home') }}" class="{{ $linkBase }} {{ request()->routeIs('home') ? $linkActive : $linkIdle }}">Home</a>
                    <a href="{{ route('about') }}" class="{{ $linkBase }} {{ request()->routeIs('about') ? $linkActive : $linkIdle }}">About</a>
                    <a href="{{ route('login') }}" class="{{ $linkBase }} {{ $linkIdle }}">Sign in</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
