<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class VoucherUsageHistory extends Model
{
    public $timestamps = false;
    const CREATED_AT = 'used_at';
    const UPDATED_AT = null;
 
    protected $fillable = ['user_id', 'voucher_id', 'invoice_id'];
 
    public function user(): BelongsTo    { return $this->belongsTo(User::class); }
    public function voucher(): BelongsTo { return $this->belongsTo(Voucher::class); }
    public function invoice(): BelongsTo { return $this->belongsTo(Invoice::class); }
}