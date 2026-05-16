<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyRevenue extends Model
{
    protected $table = 'daily_revenue';

    protected $fillable = [
        'branch_id', 'date',
        'total_revenue', 'invoice_count', 'ticket_count',
    ];
 
    protected $casts = [
        'date' => 'date',
    ];
 
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }
}