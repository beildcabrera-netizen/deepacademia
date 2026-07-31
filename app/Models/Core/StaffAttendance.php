<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StaffAttendance extends Model
{
    use HasFactory;

    protected $table = 'staff_attendances';

    protected $fillable = [
        'employee_id',
        'date',
        'entry_time',
        'exit_time',
        'entry_method',
        'exit_method',
        'entry_verified_by',
        'exit_verified_by',
        'status',
        'raw_hours',
        'payable_hours',
        'paused_at',
        'resumed_at',
        'total_pause_minutes',
        'auto_closed_at',
    ];

    protected $casts = [
        'date' => 'date',
        'entry_time' => 'datetime:H:i',
        'exit_time' => 'datetime:H:i',
        'paused_at' => 'datetime:H:i',
        'resumed_at' => 'datetime:H:i',
        'auto_closed_at' => 'datetime:H:i',
        'raw_hours' => 'decimal:2',
        'payable_hours' => 'decimal:2',
        'total_pause_minutes' => 'integer',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
