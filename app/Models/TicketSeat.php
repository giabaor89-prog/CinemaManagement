<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Replaces: ShowtimeSeat
 *
 * Option B — Lazy Generation:
 *   Available seats have NO row in this table.
 *   A row only exists when a seat is holding or sold.
 *
 * Race condition lock:
 *   UNIQUE(showtime_id, seat_id) — concurrent INSERTs for the same seat
 *   will throw a duplicate-key exception, which the Service catches.
 */
class TicketSeat extends Model
{
    public $timestamps = false;

    // Explicitly declare created_at only (no updated_at)
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'showtime_id', 'seat_id', 'room_id',
        'status', 'price_at_booking', 'holding_until',
    ];

    protected $casts = [
        'holding_until' => 'datetime',
        'created_at'    => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function showtime(): BelongsTo
    {
        return $this->belongsTo(Showtime::class);
    }

    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }

    /**
     * Backward compatibility: older views use physicalSeat
     * Maps to the new seat relationship
     */
    public function physicalSeat(): BelongsTo
    {
        return $this->seat();
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(ScreeningRoom::class, 'room_id');
    }

    public function invoiceDetail(): HasOne
    {
        return $this->hasOne(InvoiceDetail::class, 'ticket_seat_id');
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function isHolding(): bool
    {
        return $this->status === 'holding';
    }

    public function isSold(): bool
    {
        return $this->status === 'sold';
    }

    public function isHoldingExpired(): bool
    {
        return $this->isHolding()
            && $this->holding_until
            && $this->holding_until->isPast();
    }

    // Convenience accessor to physical seat label
    public function getFullLabelAttribute(): string
    {
        return $this->seat?->full_label ?? '';
    }
}