<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OpenHouseSession extends Model
{
    protected $fillable = [
        'title',
        'level',
        'event_date',
        'event_time',
        'location',
        'total_seats',
        'max_seats_per_booking',
        'description',
        'is_active',
    ];

    protected $casts = [
        'event_date'            => 'date',
        'total_seats'           => 'integer',
        'max_seats_per_booking' => 'integer',
        'is_active'             => 'boolean',
    ];

    public function bookings(): HasMany
    {
        return $this->hasMany(OpenHouseBooking::class);
    }

    // Menghitung jumlah kursi yang sudah dipesan (selain yang dibatalkan)
    public function getBookedSeatsCountAttribute(): int
    {
        return (int) $this->bookings()
            ->where('status', '!=', 'Cancelled')
            ->sum('seats_count');
    }

    // Menghitung sisa kursi yang tersedia
    public function getRemainingSeatsAttribute(): int
    {
        return max(0, $this->total_seats - $this->booked_seats_count);
    }

    // Mengambil daftar nomor kursi (A1, A2, dst.) yang sudah terisi pada sesi ini
    public function getOccupiedSeatNumbersAttribute(): array
    {
        $seats = [];
        $records = $this->bookings()
            ->where('status', '!=', 'Cancelled')
            ->pluck('seat_numbers');

        foreach ($records as $row) {
            $parts = array_map('trim', explode(',', (string) $row));
            foreach ($parts as $seat) {
                if ($seat !== '') {
                    $seats[] = strtoupper($seat);
                }
            }
        }

        return array_values(array_unique($seats));
    }

    protected static function booted()
    {
        static::created(function ($session) {
            // Membuat header kolom Excel/CSV secara otomatis
            $header = "Kode Booking,Nama Orang Tua,WhatsApp,Email,Nama Siswa,Child's Date of Birth,School,Domicile,Jenjang,Jumlah Kursi,Status,Waktu Daftar\n";
            \Illuminate\Support\Facades\Storage::disk('local')->put("open_house/rekap_sesi_{$session->id}.csv", $header);
        });
    }
}