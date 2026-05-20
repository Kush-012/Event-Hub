<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OrganiserController extends Controller
{
    /**
     * Organiser Dashboard — stats overview.
     */
    public function dashboard()
    {
        $user = auth()->user();
        $events = $user->events()
            ->withCount(['bookings', 'confirmedBookings'])
            ->orderBy('event_date', 'asc')
            ->get();

        $totalEvents     = $events->count();
        $totalBookings   = $events->sum('bookings_count');
        $confirmedBookings = $events->sum('confirmed_bookings_count');
        $totalRevenue    = $events->sum(fn($e) => $e->confirmed_bookings_count * $e->price);
        $totalSeats      = $events->sum('total_seats');
        $soldSeats       = $events->sum(fn($e) => $e->total_seats - $e->available_seats);
        $upcomingEvents  = $user->events()->upcoming()->count();

        // Flat serialisable array for Alpine.js event switcher
        $eventsData = $events->map(fn($e) => [
            'id'                       => $e->id,
            'title'                    => $e->title,
            'category'                 => ucfirst($e->category),
            'event_type'               => $e->event_type,
            'event_type_badge'         => $e->event_type_badge,
            'venue'                    => $e->venue,
            'formatted_date'           => $e->formatted_date,
            'event_date_short'         => $e->event_date->format('M d, Y'),
            'total_seats'              => $e->total_seats,
            'available_seats'          => $e->available_seats,
            'confirmed_bookings_count' => $e->confirmed_bookings_count,
            'bookings_count'           => $e->bookings_count,
            'price'                    => (float) $e->price,
            'formatted_price'          => $e->formatted_price,
            'banner_url'               => $e->banner_url,
            'is_past'                  => $e->is_past,
            'is_full'                  => $e->is_full,
            'seats_left_percentage'    => $e->seats_left_percentage,
            'revenue'                  => round($e->confirmed_bookings_count * $e->price, 2),
            'attendees_url'            => route('organiser.events.attendees', $e->id),
            'edit_url'                 => route('organiser.events.edit', $e->id),
            'destroy_url'              => route('organiser.events.destroy', $e->id),
        ])->values();

        return view('organiser.dashboard', compact(
            'totalEvents',
            'totalBookings',
            'confirmedBookings',
            'totalRevenue',
            'totalSeats',
            'soldSeats',
            'upcomingEvents',
            'events',
            'eventsData'
        ));
    }

    /**
     * List all events owned by this organiser.
     */
    public function events()
    {
        $events = auth()->user()->events()
            ->withCount('confirmedBookings')
            ->orderBy('event_date', 'desc')
            ->paginate(12);

        return view('organiser.events', compact('events'));
    }

    /**
     * Show the create event form.
     */
    public function create()
    {
        return view('organiser.create');
    }

    /**
     * Store a new event.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string|min:20',
            'category'       => 'required|string|in:workshop,seminar,hackathon',
            'event_type'     => 'required|in:online,in-person,hybrid',
            'venue'          => 'required_unless:event_type,online|nullable|string|max:500',
            'event_date'     => 'required|date|after:now',
            'event_end_date' => 'nullable|date|after:event_date',
            'total_seats'    => 'required|integer|min:1|max:100000',
            'price'          => 'required|numeric|min:0|max:99999.99',
            'banner'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ], [
            'title.required'        => 'Every great event needs a title.',
            'description.required'  => 'Tell attendees what your event is about.',
            'description.min'       => 'Please write at least 20 characters.',
            'category.required'     => 'Select a category for your event.',
            'event_type.required'   => 'Choose the event format.',
            'venue.required_unless' => 'A venue is required for in-person and hybrid events.',
            'event_date.required'   => 'When is your event happening?',
            'event_date.after'      => 'Start date must be in the future.',
            'event_end_date.after'  => 'End date must be after the start date.',
            'total_seats.required'  => 'How many seats are available?',
            'price.required'        => 'Set a price (use 0 for free events).',
            'banner.image'          => 'The banner must be an image file.',
            'banner.max'            => 'The banner must be less than 5MB.',
        ]);

        $bannerPath = null;
        if ($request->hasFile('banner')) {
            $bannerPath = $this->processBannerImage($request->file('banner'));
        }

        Event::create([
            'organiser_id'    => auth()->id(),
            'title'           => $validated['title'],
            'description'     => $validated['description'],
            'category'        => $validated['category'],
            'event_type'      => $validated['event_type'],
            'venue'           => $validated['venue'] ?? null,
            'event_date'      => $validated['event_date'],
            'event_end_date'  => $validated['event_end_date'] ?? null,
            'total_seats'     => $validated['total_seats'],
            'available_seats' => $validated['total_seats'],
            'price'           => $validated['price'],
            'banner_image'    => $bannerPath,
        ]);

        return redirect()->route('organiser.events')
            ->with('success', 'Event created successfully!');
    }

    /**
     * Show the edit event form.
     */
    public function edit(Event $event)
    {
        // Ensure the organiser owns this event
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.events')
                ->with('error', 'You do not own this event.');
        }

        return view('organiser.edit', compact('event'));
    }

    /**
     * Update an existing event.
     */
    public function update(Request $request, Event $event)
    {
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.events')
                ->with('error', 'You do not own this event.');
        }

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'description'    => 'required|string|min:20',
            'category'       => 'required|string|in:workshop,seminar,hackathon',
            'event_type'     => 'required|in:online,in-person,hybrid',
            'venue'          => 'required_unless:event_type,online|nullable|string|max:500',
            'event_date'     => 'required|date|after:now',
            'event_end_date' => 'nullable|date|after:event_date',
            'total_seats'    => 'required|integer|min:1|max:100000',
            'price'          => 'required|numeric|min:0|max:99999.99',
            'banner'         => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        // Handle seat recalculation
        $seatsDiff = $validated['total_seats'] - $event->total_seats;
        $newAvailable = max(0, $event->available_seats + $seatsDiff);

        $bannerPath = $event->banner_image;
        if ($request->hasFile('banner')) {
            // Delete old banner if it exists
            if ($event->banner_image) {
                Storage::disk('public')->delete($event->banner_image);
            }
            $bannerPath = $this->processBannerImage($request->file('banner'));
        }

        $event->update([
            'title'           => $validated['title'],
            'description'     => $validated['description'],
            'category'        => $validated['category'],
            'event_type'      => $validated['event_type'],
            'venue'           => $validated['venue'] ?? null,
            'event_date'      => $validated['event_date'],
            'event_end_date'  => $validated['event_end_date'] ?? null,
            'total_seats'     => $validated['total_seats'],
            'available_seats' => $newAvailable,
            'price'           => $validated['price'],
            'banner_image'    => $bannerPath,
        ]);

        return redirect()->route('organiser.events')
            ->with('success', 'Event updated successfully!');
    }

    /**
     * Delete an event.
     */
    public function destroy(Event $event)
    {
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.events')
                ->with('error', 'You do not own this event.');
        }

        // Delete the banner image
        if ($event->banner_image) {
            Storage::disk('public')->delete($event->banner_image);
        }

        $event->delete();

        return redirect()->route('organiser.events')
            ->with('success', 'Event deleted successfully.');
    }

    /**
     * View attendee list for an event.
     */
    public function attendees(Event $event)
    {
        if ($event->organiser_id !== auth()->id()) {
            return redirect()->route('organiser.events')
                ->with('error', 'You do not own this event.');
        }

        $bookings = $event->bookings()
            ->with('user')
            ->orderBy('booked_at', 'desc')
            ->paginate(20);

        return view('organiser.attendees', compact('event', 'bookings'));
    }

    // ─── Private Helpers ────────────────────────────────────────────────

    /**
     * Store the banner image.
     */
    private function processBannerImage($file): string
    {
        return $file->store('banners', 'public');
    }
}
