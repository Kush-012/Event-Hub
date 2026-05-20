<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class AttendeeController extends Controller
{
    /**
     * Browse & filter all upcoming events.
     */
    public function events(Request $request)
    {
        $events = Event::query()
            ->upcoming()
            ->available()
            ->search($request->search)
            ->byCategory($request->category)
            ->byType($request->type)
            ->byPriceRange($request->price_range)
            ->with('organiser')
            ->orderBy('event_date', 'asc')
            ->paginate(12)
            ->appends($request->query());

        // Get unique categories for the filter sidebar
        $categories = Event::upcoming()
            ->select('category')
            ->distinct()
            ->pluck('category');

        return view('attendee.events', compact('events', 'categories'));
    }

    /**
     * Show event detail page.
     */
    public function show(Event $event)
    {
        $event->load(['organiser', 'confirmedBookings']);

        // Check if current user already booked this event
        $existingBooking = null;
        if (auth()->check()) {
            $existingBooking = Booking::where('user_id', auth()->id())
                ->where('event_id', $event->id)
                ->whereIn('booking_status', ['pending', 'confirmed'])
                ->first();
        }

        // Get related events (same category, excluding current)
        $relatedEvents = Event::where('category', $event->category)
            ->where('id', '!=', $event->id)
            ->upcoming()
            ->available()
            ->limit(3)
            ->get();

        return view('attendee.show', compact('event', 'existingBooking', 'relatedEvents'));
    }

    /**
     * Atomic booking checkout with pessimistic locking.
     * Uses DB transaction + lockForUpdate() to prevent overbooking.
     */
    public function checkout(Request $request, Event $event)
    {
        $user = auth()->user();

        // Check if user already has an active booking
        $existingBooking = Booking::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->first();

        if ($existingBooking) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', 'You have already booked this event.');
        }

        // Check if event is in the past
        if ($event->event_date->isPast()) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', 'This event has already occurred.');
        }

        try {
            $booking = DB::transaction(function () use ($event, $user) {
                // Lock the event row for update — prevents race conditions
                $lockedEvent = Event::where('id', $event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Double-check seat availability under the lock
                if ($lockedEvent->available_seats <= 0) {
                    throw new \Exception('Sorry, this event is now fully booked.');
                }

                // Decrement available seats atomically
                $lockedEvent->decrement('available_seats');

                // Create the booking record
                $booking = Booking::create([
                    'user_id'        => $user->id,
                    'event_id'       => $lockedEvent->id,
                    'booking_status' => 'confirmed',
                    'booked_at'      => Carbon::now(),
                ]);

                return $booking;
            });

            return redirect()->route('attendee.booking.success', $booking)
                ->with('success', 'Booking confirmed! Your seat has been reserved.');

        } catch (\Exception $e) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Show booking success page.
     */
    public function bookingSuccess(Booking $booking)
    {
        // Ensure the booking belongs to the current user
        if ($booking->user_id !== auth()->id()) {
            return redirect()->route('attendee.events')
                ->with('error', 'Booking not found.');
        }

        $booking->load('event.organiser');

        return view('attendee.booking-success', compact('booking'));
    }

    /**
     * Show the user's bookings (my tickets).
     */
    public function myBookings()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('event.organiser')
            ->orderBy('booked_at', 'desc')
            ->paginate(12);

        return view('attendee.my-bookings', compact('bookings'));
    }

    /**
     * Cancel a booking.
     */
    public function cancelBooking(Booking $booking)
    {
        if ($booking->user_id !== auth()->id()) {
            return redirect()->route('attendee.my-bookings')
                ->with('error', 'Booking not found.');
        }

        if ($booking->isCancelled()) {
            return redirect()->route('attendee.my-bookings')
                ->with('error', 'This booking is already cancelled.');
        }

        // Check if event is in the past
        if ($booking->event->event_date->isPast()) {
            return redirect()->route('attendee.my-bookings')
                ->with('error', 'Cannot cancel a booking for a past event.');
        }

        DB::transaction(function () use ($booking) {
            $booking->update(['booking_status' => 'cancelled']);

            // Restore the seat
            $booking->event->increment('available_seats');
        });

        return redirect()->route('attendee.my-bookings')
            ->with('success', 'Booking cancelled. Your seat has been released.');
    }
}
