<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkSchedule extends Model
{
    protected $fillable = [
        'staff_id', 'branch_id', 'work_date',
        'start_time', 'end_time', 'shift_type', 'assigned_by',
    ];
 
    protected $casts = ['work_date' => 'date'];
 
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
 
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }
 
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
 
    public function workShifts(): HasMany
    {
        return $this->hasMany(WorkShift::class, 'schedule_id');
    }
}