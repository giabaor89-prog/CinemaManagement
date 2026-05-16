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
        // Upserted in CheckoutService on every successful invoice
        // One row per branch per day — complement to cinema_branches.total_revenue
        Schema::create('daily_revenue', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')
                  ->constrained('cinema_branches')->cascadeOnDelete();
            $table->date('date');
            $table->unsignedBigInteger('total_revenue')->default(0);
            $table->unsignedInteger('invoice_count')->default(0);
            $table->unsignedInteger('ticket_count')->default(0);
            $table->unique(['branch_id', 'date']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_revenue');
    }
};
