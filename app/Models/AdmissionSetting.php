<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AdmissionSetting extends Model
{
    use \App\Traits\LogsAdminActivity;
    protected $guarded = [];

    protected $casts = [
    'stages'    => 'array',
    'is_active' => 'boolean',
    ];
}
