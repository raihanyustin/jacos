<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use \App\Traits\LogsAdminActivity;
    protected $guarded = [];

    protected $casts = [
        'highlights' => 'array',
        'is_featured_dark' => 'boolean',
    ];
}