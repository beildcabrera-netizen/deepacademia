<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'person_id',
        'email',
        'password',
        'can_login',
        'is_active',
        'can_force_close_cash',
        'can_approve_discounts',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'can_login' => 'boolean',
        'is_active' => 'boolean',
        'can_force_close_cash' => 'boolean',
        'can_approve_discounts' => 'boolean',
        'last_login_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }

    public function esAdmin(): bool
    {
        $empleado = $this->person?->employee;
        return $empleado && $empleado->role?->name === 'Admin';
    }

    public function esRecepcionista(): bool
    {
        $empleado = $this->person?->employee;
        return $empleado && $empleado->role?->name === 'Recepcionista/Cajero';
    }
}
