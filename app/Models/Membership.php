<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Membership extends Model
{
    public $timestamps = false;

    protected $fillable = ['name', 'min_points'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}