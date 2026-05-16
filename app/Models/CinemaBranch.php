<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CinemaBranch extends Model
{
    protected $fillable = ['name', 'slug', 'address', 'total_revenue'];

    // ── Relationships ──────────────────────────────────────────────────────

    public function rooms(): HasMany
    {
        return $this->hasMany(ScreeningRoom::class, 'branch_id');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(User::class, 'branch_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'branch_id');
    }

    public function dailyRevenue(): HasMany
    {
        return $this->hasMany(DailyRevenue::class, 'branch_id');
    }

    public function surcharges(): HasMany
    {
        return $this->hasMany(Surcharge::class, 'branch_id');
    }

    public function workSchedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class, 'branch_id');
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class, 'branch_id');
    }
}