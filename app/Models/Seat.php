<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Replaces: PhysicalSeat
 *
 * Stores pure physical position in a room — static, rarely changes.
 * Acts as the room layout template that ticket_seats references lazily.
 */
class Seat extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'room_id', 'seat_tier_id', 'seat_type_id',
        'row_label', 'col_number', 'status',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function room(): BelongsTo
    {
        return $this->belongsTo(ScreeningRoom::class, 'room_id');
    }

    public function seatTier(): BelongsTo
    {
        return $this->belongsTo(SeatTier::class);
    }

    public function seatType(): BelongsTo
    {
        return $this->belongsTo(SeatType::class);
    }

    // All ticket records that ever referenced this physical seat
    public function ticketSeats(): HasMany
    {
        return $this->hasMany(TicketSeat::class);
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    // "A1", "B12", etc.
    public function getFullLabelAttribute(): string
    {
        return $this->row_label . $this->col_number;
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isBroken(): bool
    {
        return $this->status === 'broken';
    }

    public function isAisle(): bool
    {
        return $this->status === 'aisle';
    }
}