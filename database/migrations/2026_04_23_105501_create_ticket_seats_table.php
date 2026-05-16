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
         // Replaces: showtime_seats
        // Strategy: Option B — Lazy Generation
        //
        // Available seats have NO row here.
        // A row is inserted only when a user actually selects a seat.
        //
        // Race condition handled by UNIQUE(showtime_id, seat_id):
        //   Two concurrent INSERTs for the same seat → only one succeeds.
        //   The loser receives a duplicate-key exception → "seat just taken".
        //
        // Seat map render flow:
        //   1. Load all seats WHERE room_id = ?        (static, safe to cache)
        //   2. Load ticket_seats WHERE showtime_id = ? (dynamic, very few rows)
        //   3. Merge: seat with no ticket_seats row = available
        //
        // Holding cleanup:
        //   A scheduled job deletes stale 'holding' rows past holding_until,
        //   which implicitly returns the seat to available (no row = available).
        Schema::create('ticket_seats', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('showtime_id')
                  ->constrained('showtimes')->cascadeOnDelete();
 
            // FK to seats (replaces physical_seat_id from showtime_seats)
            $table->foreignId('seat_id')
                  ->constrained('seats')->cascadeOnDelete();
 
            // Denormalized — avoids join when rendering seat map
            // Always equals showtimes.room_id, never changes after insert
            $table->foreignId('room_id')
                  ->constrained('screening_rooms');
 
            // Only two states — 'available' is implicit (no row exists)
            $table->enum('status', ['holding', 'sold']);
 
            // Price snapshot at booking time — immutable after insert
            // = base_price × seat_tier.price_multiplier × (1 + surcharge.rate)
            $table->unsignedInteger('price_at_booking');
 
            // Null once sold; stale holding rows past this are cleaned up by job
            $table->timestamp('holding_until')->nullable();
 
            $table->timestamp('created_at')->useCurrent();
 
            // CRITICAL: this unique constraint IS the distributed lock
            $table->unique(['showtime_id', 'seat_id']);
 
            // Speed up seat map render queries
            $table->index(['showtime_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_seats');
    }
};
