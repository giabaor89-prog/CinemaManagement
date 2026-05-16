<?php 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
 
class Invoice extends Model
{
    // IMMUTABLE — no updated_at intentionally
    const UPDATED_AT = null;
 
    protected $fillable = [
        'user_id', 'staff_id', 'voucher_id', 'branch_id',
        'sub_total', 'voucher_discount', 'grand_total',
    ];
 
    // ── Relationships ──────────────────────────────────────────────────────
 
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
 
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
 
    public function voucher(): BelongsTo
    {
        return $this->belongsTo(Voucher::class);
    }
 
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }
 
    public function invoiceDetails(): HasMany
    {
        return $this->hasMany(InvoiceDetail::class);
    }
 
    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
 
    public function voucherUsage(): HasOne
    {
        return $this->hasOne(VoucherUsageHistory::class);
    }
 
    // ── Immutability guard ─────────────────────────────────────────────────
 
    public function save(array $options = []): bool
    {
        if (!$this->exists) {
            return parent::save($options);
        }
        throw new \RuntimeException('Invoice is immutable — updates are not allowed.');
    }
}