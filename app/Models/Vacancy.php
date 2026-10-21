<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use \App\Traits\LogsAdminActivity;
    protected $guarded = [];

    protected $casts = [
        'requirements' => 'array',
        'is_active' => 'boolean',
    ];
}