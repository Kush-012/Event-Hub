<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrganiserController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\StripeController;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

// ─── Public Routes ──────────────────────────────────────────────────

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/about', function () {
    if ($token = request()->cookie('auth_token')) {
        try {
            JWTAuth::setToken($token);

            if ($user = JWTAuth::authenticate()) {
                auth()->setUser($user);
            }
        } catch (\Exception $e) {
            // Keep About public if the optional token is missing, expired, or invalid.
        }
    }

    return view('about');
})->name('about');

// ─── Auth Routes (Guest Only) ──────────────────────────────────────

Route::middleware('guest.jwt')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

// ─── Authenticated Routes ──────────────────────────────────────────

Route::middleware('auth.cookie')->group(function () {
    Route::get('/home', function () {
        return view('home');
    })->name('dashboard.home');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // ─── Organiser Routes ──────────────────────────────────────────
    Route::middleware('role:organiser')->prefix('organiser')->name('organiser.')->group(function () {
        Route::get('/dashboard', [OrganiserController::class, 'dashboard'])->name('dashboard');
        Route::get('/events', [OrganiserController::class, 'events'])->name('events');
        Route::get('/events/create', [OrganiserController::class, 'create'])->name('events.create');
        Route::post('/events', [OrganiserController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [OrganiserController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [OrganiserController::class, 'update'])->name('events.update');
        Route::delete('/events/{event}', [OrganiserController::class, 'destroy'])->name('events.destroy');
        Route::get('/events/{event}/attendees', [OrganiserController::class, 'attendees'])->name('events.attendees');
    });

    // ─── Attendee Routes ───────────────────────────────────────────
    Route::middleware('role:attendee')->prefix('attendee')->name('attendee.')->group(function () {
        Route::get('/events', [AttendeeController::class, 'events'])->name('events');
        Route::get('/events/{event}', [AttendeeController::class, 'show'])->name('event.show');

        // Stripe payment routes
        Route::post('/events/{event}/checkout', [StripeController::class, 'createCheckout'])->name('event.checkout');
        Route::get('/payment/success', [StripeController::class, 'success'])->name('payment.success');
        Route::get('/payment/cancel', [StripeController::class, 'cancel'])->name('payment.cancel');

        // Legacy direct book (kept for internal use / fallback)
        Route::post('/events/{event}/book', [AttendeeController::class, 'checkout'])->name('event.book');

        Route::get('/bookings/success/{booking}', [AttendeeController::class, 'bookingSuccess'])->name('booking.success');
        Route::get('/my-bookings', [AttendeeController::class, 'myBookings'])->name('my-bookings');
        Route::patch('/bookings/{booking}/cancel', [AttendeeController::class, 'cancelBooking'])->name('booking.cancel');
    });
});

// ─── Stripe Webhook (no CSRF, no auth) ────────────────────────────
Route::post('/stripe/webhook', [StripeController::class, 'webhook'])->name('stripe.webhook');
