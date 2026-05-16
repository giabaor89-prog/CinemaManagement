<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password',
        'role_id', 'membership_id', 'branch_id',
        'avatar_url', 'points',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'password' => 'hashed',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function membership(): BelongsTo
    {
        return $this->belongsTo(Membership::class);
    }

    // Branch the user manages/works at (null for customers)
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }

    // Invoices created by this user as a customer
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'user_id');
    }

    // Invoices processed by this user as staff
    public function processedInvoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'staff_id');
    }

    public function workSchedules(): HasMany
    {
        return $this->hasMany(WorkSchedule::class, 'staff_id');
    }

    public function workShifts(): HasMany
    {
        return $this->hasMany(WorkShift::class, 'staff_id');
    }

    public function voucherUsageHistory(): HasMany
    {
        return $this->hasMany(VoucherUsageHistory::class);
    }

    // ── Role helpers ───────────────────────────────────────────────────────

    public function isOwner(): bool
    {
        return $this->role_id === Role::OWNER;
    }

    public function isManager(): bool
    {
        return $this->role_id === Role::MANAGER;
    }

    public function isStaff(): bool
    {
        return $this->role_id === Role::STAFF;
    }

    public function isCustomer(): bool
    {
        return $this->role_id === Role::CUSTOMER;
    }

    // Staff = staff OR manager OR owner (has backend access)
    public function isAdmin(): bool
    {
        return in_array($this->role_id, [Role::OWNER, Role::MANAGER, Role::STAFF]);
    }

    // Can manage other users (create staff accounts)
    public function canManageUsers(): bool
    {
        return in_array($this->role_id, [Role::OWNER, Role::MANAGER]);
    }
}