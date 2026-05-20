@extends('layouts.app')
@section('title', 'Booking Confirmed')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-lg w-full text-center animate-scale-in">
        {{-- Success Animation --}}
        <div class="relative inline-block mb-6">
            <div class="w-24 h-24 bg-gradient-to-br from-fuchsia-400 to-fuchsia-600 rounded-full flex items-center justify-center shadow-xl shadow-fuchsia-500/30">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <div class="absolute -top-1 -right-1 w-8 h-8 bg-amber-400 rounded-full flex items-center justify-center shadow-lg">
                <span class="text-sm">🎉</span>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Booking Confirmed!</h1>
        <p class="text-gray-500 mb-8">Your seat has been reserved. You're all set!</p>

        {{-- Booking Card --}}
        <div class="card p-6 text-left mb-8">
            <div class="flex items-start gap-4 mb-4 pb-4 border-b border-gray-100">
                <img src="{{ $booking->event->banner_url }}" alt="{{ $booking->event->title }}"
                     class="w-20 h-14 object-cover rounded-lg shadow-sm">
                <div class="flex-1">
                    <h3 class="font-bold text-gray-900">{{ $booking->event->title }}</h3>
                    <p class="text-sm text-gray-500">{{ $booking->event->formatted_date }}</p>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Booking ID</span>
                    <span class="font-mono font-semibold text-gray-900">#{{ str_pad($booking->id, 6, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Status</span>
                    <span class="{{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Price</span>
                    <span class="font-semibold text-gray-900">{{ $booking->event->formatted_price }}</span>
                </div>
                @if($booking->payment_status === 'paid')
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Payment</span>
                    <span class="inline-flex items-center gap-1 text-fuchsia-700 font-semibold">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Paid via Stripe
                    </span>
                </div>
                @elseif($booking->event->price == 0)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Payment</span>
                    <span class="text-fuchsia-700 font-semibold">Free event</span>
                </div>
                @endif
                @if($booking->event->venue)
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Venue</span>
                    <span class="font-medium text-gray-700 text-right max-w-[200px]">{{ $booking->event->venue }}</span>
                </div>
                @endif
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500">Booked At</span>
                    <span class="text-gray-700">{{ $booking->formatted_booked_at }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('attendee.my-bookings') }}" class="btn-primary flex-1">
                View My Tickets
            </a>
            <a href="{{ route('attendee.events') }}" class="btn-outline flex-1">
                Browse More Events
            </a>
        </div>
    </div>
</div>
@endsection
