<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class Voucher extends Model
{
    protected $fillable = [
        'code', 'discount_type', 'discount_value',
        'min_order_value', 'max_discount',
        'usage_limit', 'used_count', 'expires_at',
    ];
 
    protected $casts = [
        'expires_at' => 'datetime',
    ];
 
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
 
    public function usageHistory(): HasMany
    {
        return $this->hasMany(VoucherUsageHistory::class);
    }
 
    public function isValid(): bool
    {
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->usage_limit && $this->used_count >= $this->usage_limit) return false;
        return true;
    }
 
    public function calculateDiscount(int $subTotal): int
    {
        if ($subTotal < $this->min_order_value) return 0;
 
        $discount = $this->discount_type === 'percent'
            ? (int) round($subTotal * $this->discount_value / 100)
            : $this->discount_value;
 
        if ($this->max_discount) {
            $discount = min($discount, $this->max_discount);
        }
 
        return min($discount, $subTotal);
    }
}