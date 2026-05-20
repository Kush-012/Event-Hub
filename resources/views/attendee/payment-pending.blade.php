@extends('layouts.app')
@section('title', 'Payment Processing')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-lg w-full text-center animate-scale-in">

        {{-- Spinner Icon --}}
        <div class="relative inline-block mb-6">
            <div class="w-24 h-24 bg-gradient-to-br from-violet-400 to-violet-600 rounded-full flex items-center justify-center shadow-xl shadow-violet-500/30">
                <svg class="animate-spin w-12 h-12 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Payment Received!</h1>
        <p class="text-gray-500 mb-8">
            Your payment was successful. We're confirming your booking — this takes just a moment.
        </p>

        {{-- Booking Preview --}}
        <div class="card p-6 text-left mb-8">
            <div class="flex items-start gap-4 mb-4 pb-4 border-b border-gray-100">
                <img src="{{ $booking->event->banner_url }}" alt="{{ $booking->event->title }}"
                     class="w-20 h-14 object-cover rounded-lg shadow-sm">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-900">{{ $booking->event->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $booking->event->formatted_date }}</p>
                </div>
            </div>
            <div class="space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Booking ID</span>
                    <span class="font-mono font-semibold text-gray-900">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Status</span>
                    <span class="badge-yellow">Confirming...</span>
                </div>
            </div>
        </div>

        <div class="bg-violet-50 rounded-xl p-4 mb-6 text-sm text-violet-700 flex items-start gap-3">
            <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
            </svg>
            <p>Your booking will be confirmed automatically within a few seconds. Check <strong>My Bookings</strong> to see your confirmed ticket.</p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('attendee.my-bookings') }}" class="btn-primary flex-1">
                View My Bookings
            </a>
            <a href="{{ route('attendee.events') }}" class="btn-outline flex-1">
                Browse More Events
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto-refresh the page every 3 seconds to check if payment is confirmed
    setTimeout(function() {
        window.location.reload();
    }, 3000);
</script>
@endpush
@endsection
