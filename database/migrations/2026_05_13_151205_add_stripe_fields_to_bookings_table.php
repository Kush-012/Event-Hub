<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('stripe_session_id')->nullable()->after('booked_at')->index();
            $table->string('stripe_payment_intent')->nullable()->after('stripe_session_id');
            $table->unsignedInteger('amount_paid')->nullable()->after('stripe_payment_intent')
                  ->comment('Amount in cents');
            $table->enum('payment_status', ['unpaid', 'paid', 'refunded'])
                  ->default('unpaid')
                  ->after('amount_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'stripe_session_id',
                'stripe_payment_intent',
                'amount_paid',
                'payment_status',
            ]);
        });
    }
};
