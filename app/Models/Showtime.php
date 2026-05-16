<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Showtime extends Model
{
    protected $fillable = [
        'movie_id', 'room_id', 'start_time',
        'base_price', 'available_seats',
    ];

    protected $casts = [
        'start_time' => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(ScreeningRoom::class, 'room_id');
    }

    // Only booked/held seats — available seats have no row (Option B)
    public function ticketSeats(): HasMany
    {
        return $this->hasMany(TicketSeat::class);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function getSoldTicketSeats(): HasMany
    {
        return $this->hasMany(TicketSeat::class)->where('status', 'sold');
    }

    public function getHoldingTicketSeats(): HasMany
    {
        return $this->hasMany(TicketSeat::class)->where('status', 'holding');
    }
}