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
        Schema::create('showtimes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movie_id')
                  ->constrained('movies')->cascadeOnDelete();
            $table->foreignId('room_id')
                  ->constrained('screening_rooms')->cascadeOnDelete();
            $table->dateTime('start_time');
            // Base price per ticket for this showtime — replaces hardcoded 85000
            // Final price = base_price × seat_tier.price_multiplier × (1 + surcharge.rate)
            $table->unsignedInteger('base_price')->default(85000);
            // Cached count — decremented on each sold ticket
            // Avoids COUNT(*) for "X seats left" display
            $table->unsignedSmallInteger('available_seats')->default(0);
            $table->timestamps();
            $table->unique(['room_id', 'start_time']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};
