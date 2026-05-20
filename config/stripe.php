<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Stripe API Keys
    |--------------------------------------------------------------------------
    |
    | Your Stripe publishable key is used on the frontend (Stripe.js), while
    | the secret key is used server-side to create Checkout sessions, etc.
    |
    */

    'key'             => env('STRIPE_KEY', ''),
    'secret'          => env('STRIPE_SECRET', ''),
    'webhook_secret'  => env('STRIPE_WEBHOOK_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    */
    'currency' => env('STRIPE_CURRENCY', 'usd'),

];
