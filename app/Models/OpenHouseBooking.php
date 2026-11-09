<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OpenHouseBooking extends Model
{
    protected $fillable = [
        'open_house_session_id',
        'booking_code',
        'parent_name',
        'whatsapp',
        'email',
        'student_name',
        'target_level',
        'seat_numbers',
        'seats_count',
        'status',
        'notes',
    ];

    protected $casts = [
        'seats_count' => 'integer',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(OpenHouseSession::class, 'open_house_session_id');
    }
}