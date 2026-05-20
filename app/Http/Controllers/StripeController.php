<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeController extends Controller
{
    public function __construct()
    {
        // Set the Stripe API key for every method in this controller
        Stripe::setApiKey(config('stripe.secret'));
    }

    // ─── Step 1: Create Stripe Checkout Session ──────────────────────────

    /**
     * Create a pending booking + Stripe Checkout Session, then redirect.
     * Free events fall through to the standard AttendeeController checkout.
     */
    public function createCheckout(Request $request, Event $event)
    {
        $user = auth()->user();

        // Validate bookability
        if ($event->is_past) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', 'This event has already occurred.');
        }

        $existingBooking = Booking::where('user_id', $user->id)
            ->where('event_id', $event->id)
            ->whereIn('booking_status', ['pending', 'confirmed'])
            ->first();

        if ($existingBooking) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', 'You have already booked this event.');
        }

        // ── Free events: skip Stripe, book directly ──────────────────────
        if ($event->price == 0) {
            return $this->bookFree($event, $user);
        }

        // ── Paid events: create Stripe Checkout Session ──────────────────
        try {
            $booking = DB::transaction(function () use ($event, $user) {
                // Lock event row to prevent race conditions
                $lockedEvent = Event::where('id', $event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedEvent->available_seats <= 0) {
                    throw new \Exception('Sorry, this event is now fully booked.');
                }

                // Decrement seat and create a PENDING booking
                $lockedEvent->decrement('available_seats');

                return Booking::create([
                    'user_id'        => $user->id,
                    'event_id'       => $lockedEvent->id,
                    'booking_status' => 'pending',
                    'payment_status' => 'unpaid',
                    'booked_at'      => Carbon::now(),
                ]);
            });

            // Create the Stripe Checkout Session
            $amountInCents = (int) round($event->price * 100);

            $session = StripeSession::create([
                'payment_method_types' => ['card'],
                'line_items'           => [[
                    'price_data' => [
                        'currency'     => config('stripe.currency', 'usd'),
                        'unit_amount'  => $amountInCents,
                        'product_data' => [
                            'name'        => $event->title,
                            'description' => 'Ticket for ' . $event->formatted_date,
                            'images'      => [
                                str_starts_with($event->banner_url, 'http')
                                    ? $event->banner_url
                                    : asset('storage/' . $event->banner_image),
                            ],
                        ],
                    ],
                    'quantity' => 1,
                ]],
                'mode'           => 'payment',
                'customer_email' => $user->email,
                'success_url'    => route('attendee.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url'     => route('attendee.payment.cancel') . '?booking_id=' . $booking->id,
                'metadata'       => [
                    'booking_id' => $booking->id,
                    'event_id'   => $event->id,
                    'user_id'    => $user->id,
                ],
            ]);

            // Store session ID on booking
            $booking->update(['stripe_session_id' => $session->id]);

            // Redirect to Stripe hosted checkout page
            return redirect($session->url);

        } catch (\Exception $e) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', $e->getMessage());
        }
    }

    // ─── Step 2a: Payment Success (Stripe redirect back) ─────────────────

    /**
     * Stripe redirects here after successful payment.
     * The webhook is responsible for confirming the booking;
     * this page just shows a "processing" message and links to My Bookings.
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('attendee.events');
        }

        // Try to find the booking by session ID
        $booking = Booking::where('stripe_session_id', $sessionId)->first();

        if (!$booking || $booking->user_id !== auth()->id()) {
            return redirect()->route('attendee.events')
                ->with('error', 'Booking not found.');
        }

        // Synchronously verify with Stripe in case the webhook is delayed or not configured
        if ($booking->booking_status !== 'confirmed') {
            try {
                $session = \Stripe\Checkout\Session::retrieve($sessionId);
                if ($session->payment_status === 'paid') {
                    DB::transaction(function () use ($booking, $session) {
                        $booking->update([
                            'booking_status'         => 'confirmed',
                            'payment_status'         => 'paid',
                            'stripe_payment_intent'  => $session->payment_intent,
                            'amount_paid'            => $session->amount_total, // in cents
                        ]);
                    });
                    $booking->refresh();
                }
            } catch (\Exception $e) {
                // Silently fall back to pending view/webhook if API call fails
            }
        }

        // If booking is now confirmed, show the full success page
        if ($booking->booking_status === 'confirmed') {
            return redirect()->route('attendee.booking.success', $booking)
                ->with('success', 'Payment successful! Your booking is confirmed.');
        }

        // Webhook hasn't fired yet — show a pending confirmation page
        return view('attendee.payment-pending', compact('booking'));
    }

    // ─── Step 2b: Payment Cancelled (Stripe redirect back) ───────────────

    /**
     * Stripe redirects here when the user clicks "Back" on the Stripe page.
     * We release the held seat and delete the pending booking.
     */
    public function cancel(Request $request)
    {
        $bookingId = $request->query('booking_id');

        if ($bookingId) {
            $booking = Booking::find($bookingId);

            if ($booking && $booking->user_id === auth()->id() && $booking->booking_status === 'pending') {
                DB::transaction(function () use ($booking) {
                    // Restore the seat
                    $booking->event->increment('available_seats');
                    $booking->delete();
                });
            }
        }

        return view('attendee.payment-cancel');
    }

    // ─── Step 3: Stripe Webhook ───────────────────────────────────────────

    /**
     * Handle Stripe webhooks (checkout.session.completed, etc.)
     * This is the authoritative confirmation — NOT the success redirect.
     */
    public function webhook(Request $request)
    {
        $payload       = $request->getContent();
        $sigHeader     = $request->header('Stripe-Signature');
        $webhookSecret = config('stripe.webhook_secret');

        // If no webhook secret configured, skip signature verification (dev mode)
        if ($webhookSecret) {
            try {
                $event = Webhook::constructEvent($payload, $sigHeader, $webhookSecret);
            } catch (SignatureVerificationException $e) {
                return response()->json(['error' => 'Invalid signature'], 400);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
        } else {
            // Parse payload without signature verification
            $event = \Stripe\Event::constructFrom(json_decode($payload, true));
        }

        // Handle the event type
        match ($event->type) {
            'checkout.session.completed' => $this->handleCheckoutCompleted($event->data->object),
            'checkout.session.expired'   => $this->handleCheckoutExpired($event->data->object),
            default                      => null,
        };

        return response()->json(['status' => 'ok']);
    }

    // ─── Private Helpers ──────────────────────────────────────────────────

    /**
     * Handle checkout.session.completed — confirm the booking.
     */
    private function handleCheckoutCompleted(\Stripe\Checkout\Session $session): void
    {
        $booking = Booking::where('stripe_session_id', $session->id)->first();

        if (!$booking) {
            return;
        }

        DB::transaction(function () use ($booking, $session) {
            $booking->update([
                'booking_status'         => 'confirmed',
                'payment_status'         => 'paid',
                'stripe_payment_intent'  => $session->payment_intent,
                'amount_paid'            => $session->amount_total, // in cents
            ]);
        });
    }

    /**
     * Handle checkout.session.expired — release the pending seat.
     */
    private function handleCheckoutExpired(\Stripe\Checkout\Session $session): void
    {
        $booking = Booking::where('stripe_session_id', $session->id)
            ->where('booking_status', 'pending')
            ->first();

        if (!$booking) {
            return;
        }

        DB::transaction(function () use ($booking) {
            $booking->event->increment('available_seats');
            $booking->delete();
        });
    }

    /**
     * Book a free event directly (no payment needed).
     */
    private function bookFree(Event $event, $user)
    {
        try {
            $booking = DB::transaction(function () use ($event, $user) {
                $lockedEvent = Event::where('id', $event->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedEvent->available_seats <= 0) {
                    throw new \Exception('Sorry, this event is now fully booked.');
                }

                $lockedEvent->decrement('available_seats');

                return Booking::create([
                    'user_id'        => $user->id,
                    'event_id'       => $lockedEvent->id,
                    'booking_status' => 'confirmed',
                    'payment_status' => 'unpaid', // free, no charge
                    'booked_at'      => Carbon::now(),
                ]);
            });

            return redirect()->route('attendee.booking.success', $booking)
                ->with('success', 'Booking confirmed! Your free seat has been reserved.');

        } catch (\Exception $e) {
            return redirect()->route('attendee.event.show', $event)
                ->with('error', $e->getMessage());
        }
    }
}
