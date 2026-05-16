<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    // 1=owner | 2=manager | 3=staff | 4=customer
    const OWNER    = 1;
    const MANAGER  = 2;
    const STAFF    = 3;
    const CUSTOMER = 4;

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}