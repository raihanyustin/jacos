<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use \App\Traits\LogsAdminActivity;
    protected $guarded = [];

    protected $casts = [
        'published_at' => 'date',
        'is_featured' => 'boolean',
    ];
}