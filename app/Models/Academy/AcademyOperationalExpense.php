<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademyOperationalExpense extends Model
{
    use HasFactory;

    protected $table = 'academy_operational_expenses';

    protected $fillable = [
        'category',
        'description',
        'amount',
        'expense_date',
        'registered_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];
}
