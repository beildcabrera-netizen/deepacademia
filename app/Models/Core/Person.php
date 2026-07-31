<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Person extends Model
{
    use HasFactory;

    protected $table = 'people';

    protected $fillable = [
        'ci_number',
        'first_name',
        'last_name',
        'phone',
        'whatsapp_phone',
        'address',
        'birth_date',
        'emergency_contact_name',
        'emergency_contact_phone',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'person_id');
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class, 'person_id');
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class, 'person_id');
    }

    public function card(): HasOne
    {
        return $this->hasOne(Card::class, 'person_id');
    }
}
