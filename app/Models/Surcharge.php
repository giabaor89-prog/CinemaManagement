<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Surcharge extends Model
{
    protected $fillable = [
        'event_name', 'date', 'date_from', 'date_to',
        'seat_tier_id', 'branch_id', 'rate', 'created_by',
    ];
 
    protected $casts = [
        'date'      => 'date',
        'date_from' => 'date',
        'date_to'   => 'date',
        'rate'      => 'decimal:2',
    ];
 
    public function seatTier(): BelongsTo
    {
        return $this->belongsTo(SeatTier::class);
    }
 
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }
 
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}