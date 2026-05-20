<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organiser_id')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->string('category');
            $table->enum('event_type', ['online', 'in-person', 'hybrid']);
            $table->string('venue')->nullable();
            $table->dateTime('event_date');
            $table->unsignedInteger('total_seats');
            $table->unsignedInteger('available_seats');
            $table->decimal('price', 10, 2)->default(0.00);
            $table->string('banner_image')->nullable();
            $table->timestamps();
        });

        // Add CHECK constraint to prevent negative available_seats
        DB::statement('ALTER TABLE events ADD CONSTRAINT chk_available_seats CHECK (available_seats >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
