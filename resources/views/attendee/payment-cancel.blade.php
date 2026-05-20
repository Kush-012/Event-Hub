@extends('layouts.app')
@section('title', 'Payment Cancelled')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-lg w-full text-center animate-scale-in">

        {{-- Cancel Icon --}}
        <div class="relative inline-block mb-6">
            <div class="w-24 h-24 bg-gradient-to-br from-amber-400 to-orange-500 rounded-full flex items-center justify-center shadow-xl shadow-orange-500/30">
                <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
        </div>

        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Payment Cancelled</h1>
        <p class="text-gray-500 mb-8">
            No worries — your payment was cancelled and you have not been charged.<br>
            Your seat has been released back to the pool.
        </p>

        {{-- Info Card --}}
        <div class="card p-6 text-left mb-8 border-l-4 border-amber-400">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-amber-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <div>
                    <p class="text-sm font-semibold text-gray-900 mb-1">What happened?</p>
                    <p class="text-sm text-gray-500">You left the Stripe checkout page before completing the payment. No charge was made to your card.</p>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <a href="{{ route('attendee.events') }}" class="btn-coral flex-1">
                Try Again — Browse Events
            </a>
            <a href="{{ route('attendee.my-bookings') }}" class="btn-outline flex-1">
                My Bookings
            </a>
        </div>
    </div>
</div>
@endsection
