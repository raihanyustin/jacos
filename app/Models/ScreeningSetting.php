<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ScreeningSetting extends Model
{
    protected $fillable = [
        'title',
        'is_open',
        'event_date',
        'event_date_text',
        'location_text',
        'seat_quota',
        'preschool_quota',
        'primary_quota',
        'confirmation_deadline',
        'deadline_short',
        'deadline_full',
        'box_b_primary_info',
        'box_b_preschool_info',
        'box_b_important_note',
        'box_d_rules',
    ];

    protected $casts = [
        'is_open'               => 'boolean',
        'event_date'            => 'date',
        'confirmation_deadline' => 'datetime',
        'seat_quota'            => 'integer',
        'preschool_quota'       => 'integer',
        'primary_quota'         => 'integer',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $setting) {
            if ($setting->event_date) {
                $setting->event_date_text = Carbon::parse($setting->event_date)
                    ->locale('id')
                    ->translatedFormat('l, d F Y');
            }

            if ($setting->confirmation_deadline) {
                $dt = Carbon::parse($setting->confirmation_deadline)->locale('id');
                $setting->deadline_short = $dt->translatedFormat('l, d M Y') . ' (' . $dt->format('H.i') . ' WIB)';
                $setting->deadline_full  = $dt->translatedFormat('l, d F Y') . ', pukul ' . $dt->format('H.i') . ' WIB';
            }

            // Sinkronisasi total kuota gabungan
            $setting->seat_quota = (int) $setting->preschool_quota + (int) $setting->primary_quota;
        });

        // Saat 1 screening dibuka/dibuat aktif, otomatis tutup screening lama agar jadi rekap
        static::saved(function (self $setting) {
            if ($setting->is_open) {
                static::where('id', '!=', $setting->id)
                    ->where('is_open', true)
                    ->update(['is_open' => false]);
            }
        });
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(StudentScreening::class, 'screening_setting_id');
    }

    public static function current(): self
    {
        $active = static::where('is_open', true)->latest('id')->first();
        if ($active) {
            return $active;
        }

        $latest = static::latest('id')->first();
        if ($latest) {
            return $latest;
        }

        return static::create([
            'title'                 => 'Screening Batch 1 — Sabtu, 21 November 2026',
            'is_open'               => true,
            'event_date'            => '2026-11-21',
            'location_text'         => 'Gedung Preschool & Kindergarten, JACOS',
            'preschool_quota'       => 20,
            'primary_quota'         => 20,
            'confirmation_deadline' => '2026-11-16 17:00:00',
            'box_b_primary_info'    => "Waktu: 08.00 – 10.00 WIB\nPeserta wajib hadir paling lambat pukul 07.30 WIB untuk registrasi dan persiapan.",
            'box_b_preschool_info'  => "Observasi dilaksanakan secara individual dan bergiliran.\nBagi peserta yang mengonfirmasi hadir, panitia akan menyusun dan menyampaikan jadwal giliran observasi masing-masing anak.",
            'box_b_important_note'  => 'Orang tua wajib hadir bersama anak 30 menit sebelum jadwal giliran observasi yang ditentukan.',
            'box_d_rules'           => implode("\n", [
                'Kehadiran: Peserta wajib hadir 30 menit sebelum jadwal observasi masing-masing.',
                'Pakaian: Anak mengenakan pakaian yang sopan, rapi, dan nyaman untuk beraktivitas.',
                'Air minum: Seluruh peserta wajib membawa botol atau tumbler berisi air minum.',
                'Alat tulis: Peserta Primary School Grade 1 wajib membawa pensil atau pulpen serta penghapus pribadi. Peserta Preschool & Kindergarten tidak diwajibkan membawa alat tulis.',
                'Pendampingan: Orang tua Primary School Grade 1 menunggu di area yang disediakan. Orang tua Preschool & Kindergarten diperbolehkan mendampingi anak sesuai arahan psikolog.',
                'Ruang tunggu: Sekolah menyediakan area tunggu bagi orang tua.',
                'Kondisi anak: Mohon memastikan anak hadir dalam keadaan sehat, mendapatkan istirahat yang cukup, dan telah sarapan.',
                'Ketidakhadiran: Orang tua yang berhalangan hadir tetap dimohon memberikan konfirmasi melalui formulir ini.',
            ]),
        ]);
    }

    // --- Kuota Preschool & Kindergarten ---
    public function getPreschoolUsedCountAttribute(): int
    {
        return $this->screenings()
            ->where('attendance_status', 'Hadir')
            ->where('target_level', 'not like', '%Primary School%')
            ->count();
    }

    public function getPreschoolRemainingAttribute(): ?int
    {
        if ($this->preschool_quota <= 0) {
            return null; // 0 = tanpa batas
        }

        return max(0, $this->preschool_quota - $this->preschool_used_count);
    }

    public function getIsPreschoolFullAttribute(): bool
    {
        return $this->preschool_remaining !== null && $this->preschool_remaining <= 0;
    }

    // --- Kuota Primary School ---
    public function getPrimaryUsedCountAttribute(): int
    {
        return $this->screenings()
            ->where('attendance_status', 'Hadir')
            ->where('target_level', 'like', '%Primary School%')
            ->count();
    }

    public function getPrimaryRemainingAttribute(): ?int
    {
        if ($this->primary_quota <= 0) {
            return null; // 0 = tanpa batas
        }

        return max(0, $this->primary_quota - $this->primary_used_count);
    }

    public function getIsPrimaryFullAttribute(): bool
    {
        return $this->primary_remaining !== null && $this->primary_remaining <= 0;
    }

    // --- Helper cek kuota berdasarkan jenjang ---
    public function isLevelFull(string $targetLevel): bool
    {
        return str_contains($targetLevel, 'Primary School')
            ? $this->is_primary_full
            : $this->is_preschool_full;
    }

    public function getLevelRemaining(string $targetLevel): ?int
    {
        return str_contains($targetLevel, 'Primary School')
            ? $this->primary_remaining
            : $this->preschool_remaining;
    }

    // --- Ringkasan Gabungan ---
    public function getUsedSeatsCountAttribute(): int
    {
        return $this->screenings()->where('attendance_status', 'Hadir')->count();
    }

    public function getAbsentCountAttribute(): int
    {
        return $this->screenings()->where('attendance_status', 'Tidak Hadir')->count();
    }

    public function getIsQuotaFullAttribute(): bool
    {
        return $this->is_preschool_full && $this->is_primary_full;
    }
}
