<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PayrollRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'period_description',
        'period_start',
        'period_end',
        'hours_registered',
        'hours_expected',
        'hours_payable',
        'suggested_amount',
        'amount_paid',
        'salary_type_snapshot',
        'payment_basis_snapshot',
        'hourly_rate_snapshot',
        'fixed_salary_snapshot',
        'notes',
        'registered_by',
        'paid_at',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end' => 'date',
        'hours_registered' => 'decimal:2',
        'hours_expected' => 'decimal:2',
        'hours_payable' => 'decimal:2',
        'suggested_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
        'hourly_rate_snapshot' => 'decimal:2',
        'fixed_salary_snapshot' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
