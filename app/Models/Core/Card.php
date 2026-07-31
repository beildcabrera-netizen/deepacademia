<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Card extends Model
{
    use HasFactory;

    protected $fillable = [
        'person_id',
        'barcode',
        'card_type',
        'printed_at',
        'reprinted_count',
        'is_active',
    ];

    protected $casts = [
        'printed_at' => 'datetime',
        'reprinted_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class, 'person_id');
    }
}
