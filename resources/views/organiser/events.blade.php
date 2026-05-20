@extends('layouts.app')
@section('title', 'My Events')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Header --}}
    <div class="flex items-center justify-between mb-8 animate-fade-in">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">My Events</h1>
            <p class="mt-1 text-gray-500">Manage all your events in one place.</p>
        </div>
        <a href="{{ route('organiser.events.create') }}" class="btn-primary">
            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Event
        </a>
    </div>

    @if($events->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 animate-slide-up">
            @foreach($events as $event)
                <div class="card overflow-hidden group"
                     x-data="{ showDeleteModal: false }">
                    {{-- Banner --}}
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ $event->banner_url }}" alt="{{ $event->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <div class="absolute top-3 left-3 flex gap-2">
                            <span class="badge bg-white/90 backdrop-blur-sm text-gray-800 text-xs">{{ $event->event_type_badge }}</span>
                            @if($event->is_past)
                                <span class="badge bg-gray-800/80 text-white text-xs">Past</span>
                            @endif
                        </div>
                        <div class="absolute bottom-3 left-3">
                            <span class="text-white text-lg font-bold">{{ $event->formatted_price }}</span>
                        </div>
                    </div>
                    {{-- Content --}}
                    <div class="p-5">
                        <h3 class="text-lg font-bold text-gray-900 mb-1 truncate">{{ $event->title }}</h3>
                        <p class="text-sm text-gray-500 mb-3 flex items-center gap-1.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            {{ $event->event_date->format('M d, Y \a\t g:i A') }}
                        </p>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-sm text-gray-600">
                                <span class="font-semibold text-violet-600">{{ $event->confirmed_bookings_count }}</span> bookings
                            </span>
                            <span class="text-sm {{ $event->is_full ? 'text-red-600 font-semibold' : 'text-gray-600' }}">
                                {{ $event->available_seats }}/{{ $event->total_seats }} seats left
                            </span>
                        </div>
                        {{-- Actions --}}
                        <div class="flex items-center gap-2 pt-3 border-t border-gray-100">
                            <a href="{{ route('organiser.events.attendees', $event) }}"
                               class="flex-1 text-center px-3 py-2 text-xs font-medium text-violet-600 bg-violet-50 rounded-lg hover:bg-violet-100 transition-colors">
                                Attendees
                            </a>
                            <a href="{{ route('organiser.events.edit', $event) }}"
                               class="flex-1 text-center px-3 py-2 text-xs font-medium text-amber-600 bg-amber-50 rounded-lg hover:bg-amber-100 transition-colors">
                                Edit
                            </a>
                            <button type="button"
                                    @click="showDeleteModal = true"
                                    class="flex-1 px-3 py-2 text-xs font-medium text-red-600 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                                Delete
                            </button>
                        </div>
                    </div>

                    {{-- Delete Confirmation Modal --}}
                    <div x-show="showDeleteModal"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0"
                         x-transition:enter-end="opacity-100"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100"
                         x-transition:leave-end="opacity-0"
                         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
                         style="display: none;">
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
                                Are you sure you want to delete <span class="font-semibold text-gray-900">{{ $event->title }}</span>? All associated bookings will also be removed.
                            </p>
                            <div class="flex gap-3">
                                <button type="button"
                                        @click="showDeleteModal = false"
                                        class="flex-1 px-4 py-2 text-sm font-semibold text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors">
                                    Cancel
                                </button>
                                <form method="POST" action="{{ route('organiser.events.destroy', $event) }}" class="flex-1">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            class="w-full px-4 py-2 text-sm font-semibold text-white bg-red-600 rounded-xl hover:bg-red-700 transition-colors">
                                        Yes, Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $events->links() }}
        </div>
    @else
        <div class="card p-12 text-center animate-fade-in">
            <div class="text-5xl mb-4">📅</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No Events Created</h3>
            <p class="text-gray-500 mb-6">Start by creating your first event to get going.</p>
            <a href="{{ route('organiser.events.create') }}" class="btn-primary">Create Event</a>
        </div>
    @endif
</div>
@endsection

