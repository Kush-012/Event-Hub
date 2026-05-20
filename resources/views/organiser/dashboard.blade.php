@extends('layouts.app')
@section('title', 'Organiser Dashboard')

@section('content')
<div class="organiser-dashboard max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- ── Header ── --}}
    <div class="mb-8 animate-fade-in">
        <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
        <p class="mt-1 text-gray-500">Welcome back, <span class="font-semibold text-violet-600">{{ auth()->user()->name }}</span>. Here's your overview.</p>
    </div>

    {{-- ── Aggregate Stat Cards ── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10 animate-slide-up">
        <div class="stat-card dashboard-stat group hover:border-violet-200">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 bg-violet-100 rounded-xl flex items-center justify-center group-hover:bg-violet-200 transition-colors">
                    <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <span class="badge-violet">All</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $totalEvents }}</p>
            <p class="text-sm text-gray-500">Total Events</p>
        </div>

        <div class="stat-card dashboard-stat group hover:border-fuchsia-200">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 bg-fuchsia-100 rounded-xl flex items-center justify-center group-hover:bg-fuchsia-200 transition-colors">
                    <svg class="w-5 h-5 text-fuchsia-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <span class="badge-green">Active</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $upcomingEvents }}</p>
            <p class="text-sm text-gray-500">Upcoming</p>
        </div>

        <div class="stat-card dashboard-stat group hover:border-coral-200">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 bg-coral-100 rounded-xl flex items-center justify-center group-hover:bg-coral-200 transition-colors">
                    <svg class="w-5 h-5 text-coral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                </div>
                <span class="badge-coral">Confirmed</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 mt-2">{{ $confirmedBookings }}</p>
            <p class="text-sm text-gray-500">Bookings</p>
        </div>

        <div class="stat-card dashboard-stat group hover:border-amber-200">
            <div class="flex items-center justify-between">
                <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center group-hover:bg-amber-200 transition-colors">
                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="badge-yellow">Revenue</span>
            </div>
            <p class="text-3xl font-bold text-gray-900 mt-2">${{ number_format($totalRevenue, 0) }}</p>
            <p class="text-sm text-gray-500">Total Revenue</p>
        </div>
    </div>

    {{-- ── Overall Capacity Bar ── --}}
    <div class="card p-5 mb-8">
        <div class="flex items-center justify-between mb-2">
            <span class="text-sm font-semibold text-gray-700">Overall Seat Occupancy</span>
            @php $pct = $totalSeats > 0 ? round(($soldSeats / $totalSeats) * 100) : 0; @endphp
            <span class="text-sm font-bold text-gray-900">{{ $soldSeats }} / {{ $totalSeats }} sold ({{ $pct }}%)</span>
        </div>
        <div class="w-full bg-gray-100 rounded-full h-3 overflow-hidden">
            <div class="h-full bg-violet-600 rounded-full transition-all duration-1000"
                 style="width: {{ $pct }}%"></div>
        </div>
    </div>

    {{-- ── Event-Wise Detail Panel ── --}}
    @if($events->count() > 0)
        <div x-data='eventDashboard(@json($eventsData))' class="animate-slide-up">

            {{-- Section Header --}}
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Event Details</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Detailed stats for each of your events</p>
                </div>
                <a href="{{ route('organiser.events.create') }}" class="btn-primary text-sm !px-4 !py-2">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Event
                </a>
            </div>

            {{-- Two-Column Layout: Detail (left) + Switcher (right) --}}
            <div class="flex gap-6" :class="events.length > 1 ? 'flex-col lg:flex-row' : 'flex-col'">

                {{-- ── LEFT: Selected Event Detail Card ── --}}
                <div class="flex-1 min-w-0">
                    <template x-if="current">
                        <div class="card overflow-hidden">
                            {{-- Banner --}}
                            <div class="relative h-52 overflow-hidden">
                                <img :src="current.banner_url" :alt="current.title"
                                     class="w-full h-full object-cover transition-all duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>

                                {{-- Badges --}}
                                <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                    <span class="badge bg-white/90 backdrop-blur-sm text-gray-800 shadow-sm"
                                          x-text="current.event_type_badge"></span>
                                    <span class="badge bg-violet-500/90 backdrop-blur-sm text-white shadow-sm"
                                          x-text="current.category"></span>
                                    <template x-if="current.is_past">
                                        <span class="badge bg-gray-700/80 text-gray-200">Past</span>
                                    </template>
                                </div>

                                {{-- Price bottom-right --}}
                                <div class="absolute bottom-4 right-4">
                                    <span class="px-3 py-1.5 bg-white/95 backdrop-blur-sm rounded-lg text-sm font-bold shadow-lg text-gray-900"
                                          x-text="current.formatted_price"></span>
                                </div>

                                {{-- Title bottom-left --}}
                                <div class="absolute bottom-4 left-4 right-24">
                                    <h3 class="text-xl font-extrabold text-white leading-tight"
                                        x-text="current.title"></h3>
                                    <p class="text-sm text-white/80 mt-1 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span x-text="current.formatted_date"></span>
                                    </p>
                                </div>
                            </div>

                            {{-- Stats Grid --}}
                            <div class="grid grid-cols-2 sm:grid-cols-4 divide-x divide-y sm:divide-y-0 divide-gray-100">
                                <div class="p-5 text-center">
                                    <p class="text-2xl font-bold text-violet-600" x-text="current.confirmed_bookings_count"></p>
                                    <p class="text-xs text-gray-500 mt-1">Confirmed Bookings</p>
                                </div>
                                <div class="p-5 text-center">
                                    <p class="text-2xl font-bold text-coral-600"
                                       x-text="'$' + current.revenue.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2})"></p>
                                    <p class="text-xs text-gray-500 mt-1">Revenue Earned</p>
                                </div>
                                <div class="p-5 text-center">
                                    <p class="text-2xl font-bold text-fuchsia-600"
                                       x-text="current.total_seats - current.available_seats"></p>
                                    <p class="text-xs text-gray-500 mt-1">Seats Sold</p>
                                </div>
                                <div class="p-5 text-center">
                                    <p class="text-2xl font-bold"
                                       :class="current.available_seats <= 0 ? 'text-red-600' : current.available_seats <= 10 ? 'text-amber-600' : 'text-gray-900'"
                                       x-text="current.available_seats"></p>
                                    <p class="text-xs text-gray-500 mt-1">Seats Available</p>
                                </div>
                            </div>

                            {{-- Seats Progress --}}
                            <div class="px-6 pb-4 pt-2">
                                <div class="flex items-center justify-between text-xs text-gray-500 mb-1.5">
                                    <span>Occupancy</span>
                                    <span class="font-semibold text-gray-700"
                                          x-text="(100 - current.seats_left_percentage).toFixed(1) + '%'"></span>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-700"
                                         :class="current.seats_left_percentage > 50
                                             ? 'bg-fuchsia-500'
                                             : current.seats_left_percentage > 20
                                                 ? 'bg-amber-500'
                                                 : 'bg-red-500'"
                                         :style="'width:' + (100 - current.seats_left_percentage) + '%'"></div>
                                </div>
                                {{-- Sold out / low seats warning --}}
                                <template x-if="current.is_full">
                                    <p class="mt-2 text-xs font-semibold text-red-600">🚫 Sold Out</p>
                                </template>
                                <template x-if="!current.is_full && current.available_seats <= 10 && current.available_seats > 0">
                                    <p class="mt-2 text-xs font-semibold text-amber-600 flex items-center gap-1">
                                        <span class="inline-block w-2 h-2 bg-amber-500 rounded-full animate-pulse"></span>
                                        Only <span x-text="current.available_seats" class="font-bold"></span> seats left!
                                    </p>
                                </template>
                            </div>

                            {{-- Venue row (if exists) --}}
                            <template x-if="current.venue">
                                <div class="px-6 pb-4 flex items-center gap-2 text-sm text-gray-500">
                                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span x-text="current.venue"></span>
                                </div>
                            </template>

                            {{-- Action Buttons --}}
                            <div class="px-6 py-4 border-t border-gray-100 flex flex-wrap items-center gap-3">
                                <a :href="current.attendees_url"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-violet-600 bg-violet-50 rounded-lg hover:bg-violet-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    View Attendees
                                    <span class="ml-1 px-1.5 py-0.5 bg-violet-200 text-violet-700 text-xs rounded-full"
                                          x-text="current.bookings_count"></span>
                                </a>
                                <a :href="current.edit_url"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-amber-600 bg-amber-50 rounded-lg hover:bg-amber-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    Edit Event
                                </a>
                                <button type="button"
                                        @click="showDeleteModal = true"
                                        class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-semibold text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete
                                </button>

                                {{-- Delete Confirmation Modal --}}
                                <template x-if="showDeleteModal">
                                    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0"
                                         x-transition:enter-end="opacity-100"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100"
                                         x-transition:leave-end="opacity-0">
                                        <div class="bg-white rounded-2xl shadow-2xl p-6 mx-4 max-w-sm w-full"
                                             @click.away="showDeleteModal = false">
                                            <div class="flex items-center gap-3 mb-4">
                                                <div class="w-11 h-11 bg-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-base font-bold text-gray-900">Delete Event?</h3>
                                                    <p class="text-sm text-gray-500">This action cannot be undone.</p>
                                                </div>
                                            </div>
                                            <p class="text-sm text-gray-600 mb-5">
                                                Are you sure you want to delete <span class="font-semibold text-gray-900" x-text="current.title"></span>? All associated bookings will also be removed.
                                            </p>
                                            <div class="flex gap-3">
                                                <button type="button"
                                                        @click="showDeleteModal = false"
                                                        class="flex-1 px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                                                    Cancel
                                                </button>
                                                <form :action="current.destroy_url" method="POST" class="flex-1">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                            class="w-full px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700 transition-colors">
                                                        Yes, Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                                <a href="{{ route('organiser.events') }}"
                                   class="ml-auto text-sm text-gray-400 hover:text-violet-600 transition-colors">
                                    Manage all events →
                                </a>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- ── RIGHT: Event Switcher (only when >1 event) ── --}}
                <template x-if="events.length > 1">
                    <div class="w-full lg:w-72 flex-shrink-0">
                        <div class="card event-switcher p-4 sticky top-24">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-sm font-bold text-gray-700">Switch Event</h3>
                                <span class="badge-violet text-xs" x-text="selectedIndex + 1 + ' / ' + events.length"></span>
                            </div>

                            {{-- Prev / Next arrows --}}
                            <div class="flex gap-2 mb-3">
                                <button @click="prev()"
                                        :disabled="selectedIndex === 0"
                                        class="flex-1 flex items-center justify-center gap-1 py-2 text-xs font-semibold rounded-lg transition-colors"
                                        :class="selectedIndex === 0
                                            ? 'bg-gray-50 text-gray-300 cursor-not-allowed'
                                            : 'bg-violet-50 text-violet-600 hover:bg-violet-100'">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                    Prev
                                </button>
                                <button @click="next()"
                                        :disabled="selectedIndex === events.length - 1"
                                        class="flex-1 flex items-center justify-center gap-1 py-2 text-xs font-semibold rounded-lg transition-colors"
                                        :class="selectedIndex === events.length - 1
                                            ? 'bg-gray-50 text-gray-300 cursor-not-allowed'
                                            : 'bg-violet-50 text-violet-600 hover:bg-violet-100'">
                                    Next
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>

                            {{-- Scrollable Event List --}}
                            <div class="space-y-2 max-h-[420px] overflow-y-auto pr-1 scrollbar-thin">
                                <template x-for="(evt, idx) in events" :key="evt.id">
                                    <button @click="select(idx)"
                                            class="event-switcher-option w-full text-left rounded-xl border-2 transition-all duration-200 overflow-hidden"
                                            :class="selectedIndex === idx
                                                ? 'border-violet-500 ring-2 ring-violet-500/20 bg-violet-50/50'
                                                : 'border-gray-100 hover:border-violet-200 bg-white hover:bg-gray-50'">
                                        <div class="flex items-start gap-3 p-3">
                                            {{-- Thumbnail --}}
                                            <div class="w-14 h-10 rounded-lg overflow-hidden flex-shrink-0 shadow-sm">
                                                <img :src="evt.banner_url" :alt="evt.title"
                                                     class="w-full h-full object-cover">
                                            </div>
                                            {{-- Info --}}
                                            <div class="flex-1 min-w-0">
                                                <p class="text-xs font-bold text-gray-900 truncate leading-tight"
                                                   x-text="evt.title"></p>
                                                <p class="text-xs text-gray-400 mt-0.5" x-text="evt.event_date_short"></p>
                                                <div class="flex items-center gap-2 mt-1">
                                                    <span class="text-xs font-semibold text-violet-600"
                                                          x-text="evt.confirmed_bookings_count + ' booked'"></span>
                                                    <template x-if="evt.is_past">
                                                        <span class="text-xs text-gray-400">· Past</span>
                                                    </template>
                                                    <template x-if="evt.is_full && !evt.is_past">
                                                        <span class="text-xs text-red-500">· Full</span>
                                                    </template>
                                                </div>
                                            </div>
                                            {{-- Active indicator --}}
                                            <template x-if="selectedIndex === idx">
                                                <div class="w-2 h-2 bg-violet-500 rounded-full mt-1 flex-shrink-0 animate-pulse"></div>
                                            </template>
                                        </div>
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

    @else
        {{-- No events state --}}
        <div class="card p-14 text-center animate-fade-in">
            <div class="text-6xl mb-4">🎪</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No Events Yet</h3>
            <p class="text-gray-500 mb-6">Create your first event and start building your audience.</p>
            <a href="{{ route('organiser.events.create') }}" class="btn-primary">Create Your First Event</a>
        </div>
    @endif

</div>

@push('scripts')
<script>
function eventDashboard(eventsData) {
    return {
        events: eventsData,
        selectedIndex: 0,
        showDeleteModal: false,

        get current() {
            return this.events.length > 0 ? this.events[this.selectedIndex] : null;
        },

        select(idx) {
            if (idx >= 0 && idx < this.events.length) {
                this.selectedIndex = idx;
            }
        },

        next() {
            if (this.selectedIndex < this.events.length - 1) {
                this.selectedIndex++;
            }
        },

        prev() {
            if (this.selectedIndex > 0) {
                this.selectedIndex--;
            }
        },
    };
}
</script>
@endpush
@endsection
