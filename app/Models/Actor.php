<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Actor extends Model
{
    public $timestamps = false;
    protected $fillable = ['name', 'portrait_url'];
 
    public function movies(): BelongsToMany
    {
        return $this->belongsToMany(Movie::class, 'movie_actor')
                    ->withPivot('role_name', 'display_order');
    }
}