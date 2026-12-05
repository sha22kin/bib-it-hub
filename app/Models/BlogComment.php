<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogComment extends Model
{
    protected $fillable = ['post', 'name', 'email', 'website', 'comment'];

    protected $casts = [
        'approved' => 'boolean',
    ];
}
