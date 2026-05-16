<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkShift extends Model
{
    protected $fillable = [
        'schedule_id', 'staff_id', 'branch_id', 'work_date',
        'clock_in', 'clock_out',
        'base_salary', 'actual_salary',
        'status', 'note', 'confirmed_by',
    ];
 
    protected $casts = [
        'work_date'  => 'date',
        'clock_in'   => 'datetime',
        'clock_out'  => 'datetime',
    ];
 
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(WorkSchedule::class, 'schedule_id');
    }
 
    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
 
    public function branch(): BelongsTo
    {
        return $this->belongsTo(CinemaBranch::class, 'branch_id');
    }
 
    public function confirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }
}