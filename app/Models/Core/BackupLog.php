<?php

namespace App\Models\Core;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BackupLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        'file_name',
        'file_size',
        'performed_by',
        'notes',
    ];

    protected $casts = [
        'file_size' => 'integer',
    ];
}
