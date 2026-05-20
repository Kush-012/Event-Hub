@extends('layouts.app')
@section('title', 'Attendees — ' . $event->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8 animate-fade-in">
        <a href="{{ route('organiser.events') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 hover:text-violet-600 mb-4 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Back to Events
        </a>
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Attendee List</h1>
                <p class="mt-1 text-gray-500">{{ $event->title }} — {{ $event->event_date->format('M d, Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="badge-violet">{{ $bookings->total() }} total</span>
                <span class="badge-green">{{ $event->confirmedBookings->count() }} confirmed</span>
            </div>
        </div>
    </div>

    @if($bookings->count() > 0)
        <div class="table-container animate-slide-up">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold text-gray-600">#</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-600">Name</th>
                        <th class="px-6 py-4 text-left font-semibold text-gray-600">Email</th>
                        <th class="px-6 py-4 text-center font-semibold text-gray-600">Status</th>
                        <th class="px-6 py-4 text-right font-semibold text-gray-600">Booked At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($bookings as $index => $booking)
                        <tr class="hover:bg-gray-50/50 transition-colors">
                            <td class="px-6 py-4 text-gray-400 font-mono text-xs">
                                {{ $bookings->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gradient-to-br from-violet-400 to-violet-600 rounded-lg flex items-center justify-center">
                                        <span class="text-white text-xs font-bold">{{ strtoupper(substr($booking->user->name, 0, 1)) }}</span>
                                    </div>
                                    <span class="font-medium text-gray-900">{{ $booking->user->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-gray-600">{{ $booking->user->email }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="{{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                            </td>
                            <td class="px-6 py-4 text-right text-gray-500">
                                {{ $booking->booked_at->format('M d, Y g:i A') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $bookings->links() }}
        </div>
    @else
        <div class="card p-12 text-center animate-fade-in">
            <div class="text-5xl mb-4">👥</div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">No Attendees Yet</h3>
            <p class="text-gray-500">Share your event to get bookings.</p>
        </div>
    @endif
</div>
@endsection
