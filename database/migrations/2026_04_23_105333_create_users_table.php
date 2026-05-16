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
          Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('role_id')->default(4);      // 4 = customer
            $table->unsignedTinyInteger('membership_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();      // null for customers
 
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('avatar_url')->nullable();
            $table->unsignedInteger('points')->default(0);
            $table->rememberToken();
            $table->timestamps();
 
            $table->foreign('role_id')->references('id')->on('roles');
            $table->foreign('membership_id')->references('id')->on('memberships')->nullOnDelete();
            $table->foreign('branch_id')->references('id')->on('cinema_branches')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
