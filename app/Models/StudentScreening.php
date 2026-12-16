<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentScreening extends Model
{
    protected $fillable = [
        'screening_setting_id',
        'confirmation_code',
        'student_name',
        'target_level',
        'selected_session',
        'parent_name',
        'whatsapp',
        'email',
        'attendance_status',
        'special_notes',
        'observation_consent',
        'absence_reason',
        'statement_confirmed',
    ];

    protected $casts = [
        'observation_consent' => 'boolean',
        'statement_confirmed' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Otomatis hubungkan pendaftar baru ke gelombang screening yang sedang aktif
        static::creating(function (self $model) {
            if (empty($model->screening_setting_id)) {
                $model->screening_setting_id = ScreeningSetting::current()->id;
            }
        });
    }

    public function screeningSetting(): BelongsTo
    {
        return $this->belongsTo(ScreeningSetting::class, 'screening_setting_id');
    }

    public static function preschoolSessionsConfig(): array
    {
        return [];
    }

    public static function getSessionsQuotaStatus(): array
    {
        return [];
    }

    public function getSessionScheduleAttribute(): string
    {
        if (!empty($this->selected_session)) {
            return $this->selected_session;
        }

        $dateText = $this->screeningSetting?->event_date_text ?? ScreeningSetting::current()->event_date_text;

        if (str_contains((string) $this->target_level, 'Primary School')) {
            return "Primary School ({$dateText})";
        }

        return "Preschool & Kindergarten ({$dateText} — Jadwal giliran diinformasikan panitia)";
    }
}
