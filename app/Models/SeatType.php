<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeatType extends Model
{
    public $timestamps = false;
    protected $fillable = ['name'];
    // aisle | single | double
 
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }
}