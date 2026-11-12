<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class StudentScreening extends Model
{
    protected $fillable = [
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

    /**
     * Daftar 7 Sesi Observasi Preschool & Kindergarten (Masing-masing 5 Kuota)
     */
    public static function preschoolSessionsConfig(): array
    {
        return [
            'Sesi 1 (10.30-10.45 WIB)' => ['label' => 'Sesi 1', 'time' => '10.30-10.45 WIB', 'quota' => 5],
            'Sesi 2 (10.50-11.05 WIB)' => ['label' => 'Sesi 2', 'time' => '10.50-11.05 WIB', 'quota' => 5],
            'Sesi 3 (11.10-11.25 WIB)' => ['label' => 'Sesi 3', 'time' => '11.10-11.25 WIB', 'quota' => 5],
            'Sesi 4 (11.30-11.45 WIB)' => ['label' => 'Sesi 4', 'time' => '11.30-11.45 WIB', 'quota' => 5],
            'Sesi 5 (11.50-12.15 WIB)' => ['label' => 'Sesi 5', 'time' => '11.50-12.15 WIB', 'quota' => 5],
            'Sesi 6 (12.20-12.35 WIB)' => ['label' => 'Sesi 6', 'time' => '12.20-12.35 WIB', 'quota' => 5],
            'Sesi 7 (12.40-12.55 WIB)' => ['label' => 'Sesi 7', 'time' => '12.40-12.55 WIB', 'quota' => 5],
        ];
    }

    /**
     * Menghitung sisa kuota real-time untuk masing-masing sesi
     */
    public static function getSessionsQuotaStatus(): array
    {
        $config = self::preschoolSessionsConfig();
        $counts = [];

        if (Schema::hasTable('student_screenings') && Schema::hasColumn('student_screenings', 'selected_session')) {
            $counts = self::query()
                ->where('attendance_status', 'Hadir')
                ->whereNotNull('selected_session')
                ->selectRaw('selected_session, COUNT(*) as total')
                ->groupBy('selected_session')
                ->pluck('total', 'selected_session')
                ->toArray();
        }

        $result = [];
        foreach ($config as $key => $info) {
            $used = (int) ($counts[$key] ?? 0);
            $remaining = max(0, $info['quota'] - $used);
            $result[$key] = [
                'key'       => $key,
                'label'     => $info['label'],
                'time'      => $info['time'],
                'quota'     => $info['quota'],
                'used'      => $used,
                'remaining' => $remaining,
                'is_full'   => $remaining <= 0,
            ];
        }

        return $result;
    }

    public function getSessionScheduleAttribute(): string
    {
        if (!empty($this->selected_session)) {
            return $this->selected_session;
        }

        if (str_contains((string) $this->target_level, 'Primary School')) {
            return 'Sesi 1 — Primary School (08.00-10.00 WIB | Registrasi maks. 07.30 WIB)';
        }

        return 'Sesi 2 — Preschool & Kindergarten (10.30-12.30 WIB)';
    }
}