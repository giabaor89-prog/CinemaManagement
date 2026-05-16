<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
 
class ScreeningRoom extends Model
{
    protected $fillable = ['branch_id', 'name', 'room_type'];
 
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }
 
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class, 'room_id');
    }
 
    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class, 'room_id');
    }
}