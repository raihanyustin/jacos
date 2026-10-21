<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use \App\Traits\LogsAdminActivity;
    protected $guarded = [];
}