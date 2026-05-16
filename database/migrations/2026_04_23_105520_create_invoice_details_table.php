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
         // Each row is either a ticket (ticket_seat_id set) OR a service (service_id set)
        // FK: invoices (G6), ticket_seats (G5), services (G1)
        Schema::create('invoice_details', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('invoice_id')
                  ->constrained('invoices')->cascadeOnDelete();
 
            // XOR nullable — one of these two is set, never both on one row
            $table->foreignId('ticket_seat_id')     // replaces showtime_seat_id
                  ->nullable()->constrained('ticket_seats')->nullOnDelete();
 
            $table->foreignId('service_id')
                  ->nullable()->constrained('services')->nullOnDelete();
 
            $table->unsignedSmallInteger('quantity')->default(1);
 
            // Unit price snapshot at transaction time — replaces historical_price
            // Multiply by quantity for line total
            $table->unsignedInteger('unit_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoice_details');
    }
};
