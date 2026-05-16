<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InvoiceDetail extends Model
{
    public $timestamps = false;
 
    protected $fillable = [
        'invoice_id', 'ticket_seat_id', 'service_id',
        'quantity', 'unit_price',
    ];
 
    // ── Relationships ──────────────────────────────────────────────────────
 
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
 
    // Ticket row: ticket_seat_id is set, service_id is null
    public function ticketSeat(): BelongsTo
    {
        return $this->belongsTo(TicketSeat::class, 'ticket_seat_id');
    }

    /**
     * Backward compatibility: older views use showtimeSeat
     * Maps to the new ticketSeat relationship
     */
    public function showtimeSeat(): BelongsTo
    {
        return $this->ticketSeat();
    }
 
    // Service row: service_id is set, ticket_seat_id is null
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
 
    // ── Helpers ────────────────────────────────────────────────────────────
 
    public function isTicket(): bool
    {
        return $this->ticket_seat_id !== null;
    }
 
    public function isService(): bool
    {
        return $this->service_id !== null;
    }
 
    public function lineTotal(): int
    {
        return $this->unit_price * $this->quantity;
    }

    // ── Accessors ──────────────────────────────────────────────────────────

    public function getHistoricalPriceAttribute(): int
    {
        return $this->unit_price;
    }
}