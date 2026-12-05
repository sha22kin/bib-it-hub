<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'position', 'name', 'email', 'phone', 'address', 'linkedin', 'website',
        'experience', 'expected_salary', 'work_authorized', 'needs_sponsorship', 'note', 'cv_path',
    ];

    protected $casts = [
        'work_authorized' => 'boolean',
        'needs_sponsorship' => 'boolean',
        'read_at' => 'datetime',
    ];
}
