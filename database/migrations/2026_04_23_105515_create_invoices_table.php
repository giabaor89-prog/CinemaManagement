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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
 
            $table->foreignId('user_id')    // customer who owns the invoice
                  ->constrained('users');
 
            $table->foreignId('staff_id')   // null = self-booked online
                  ->nullable()->constrained('users')->nullOnDelete();
 
            $table->foreignId('voucher_id')
                  ->nullable()->constrained('vouchers')->nullOnDelete();
 
            // Denormalized branch_id — resolved from showtime→room→branch at checkout
            // Avoids multi-table join for per-branch revenue queries
            $table->foreignId('branch_id')
                  ->nullable()->constrained('cinema_branches')->nullOnDelete();
 
            $table->unsignedInteger('sub_total');
            $table->unsignedInteger('voucher_discount')->default(0);
            $table->unsignedInteger('grand_total');
 
            // IMMUTABLE — enforced by Invoice::save() override + InvoicePolicy
            // No updated_at column intentionally
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
