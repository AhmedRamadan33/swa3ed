<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Survey extends Model
{
    use HasFactory;

    protected $table = 'surveys';
    
    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'program',
        'activity_name',
        'attendance_type',
        'responses',
    ];

    protected $casts = [
        'responses' => 'array',
    ];
}
