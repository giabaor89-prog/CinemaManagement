<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatTier extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'price_multiplier'];
 
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
 
    public function surcharges(): HasMany
    {
        return $this->hasMany(Surcharge::class);
    }
}