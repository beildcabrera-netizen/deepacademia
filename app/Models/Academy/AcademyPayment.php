<?php

namespace App\Models\Academy;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyPayment extends Model
{
    use HasFactory;

    protected $table = 'academy_payments';

    protected $fillable = [
        'cash_session_id',
        'enrollment_id',
        'student_id',
        'amount',
        'payment_method',
        'promotion_id',
        'registered_by',
        'receipt_number',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(AcademyEnrollment::class, 'enrollment_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Core\Student::class, 'student_id');
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(AcademyPromotion::class, 'promotion_id');
    }
}
