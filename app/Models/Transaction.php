<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaction extends Model
{
    // Only created_at — no updated_at
    const UPDATED_AT = null;
 
    protected $fillable = [
        'invoice_id', 'payment_method', 'gateway_txn_id',
        'status', 'updated_by',
    ];
 
    // ── Relationships ──────────────────────────────────────────────────────
 
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
 
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
 
    // ── Helpers ────────────────────────────────────────────────────────────
 
    public function isPending(): bool   { return $this->status === 'pending'; }
    public function isSuccess(): bool   { return $this->status === 'success'; }
    public function isFailed(): bool    { return $this->status === 'failed'; }
    public function isRefunded(): bool  { return $this->status === 'refunded'; }
}