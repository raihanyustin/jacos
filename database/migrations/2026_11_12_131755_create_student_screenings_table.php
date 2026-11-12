<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_screenings', function (Blueprint $table) {
            $table->id();
            $table->string('confirmation_code')->unique(); // Contoh: OBS-JACOS-8A2F1
            $table->string('student_name'); // 1. Nama Lengkap Calon Murid
            $table->string('target_level'); // 2. Jenjang Pendidikan (P1, P2, K1, K2, Grade 1, Grade 4)
            $table->string('parent_name');  // 3. Nama Lengkap Orang Tua/Wali
            $table->string('whatsapp');     // 4. Nomor WhatsApp Aktif
            $table->string('email');        // Alamat Email untuk pengiriman konfirmasi otomatis
            $table->enum('attendance_status', ['Hadir', 'Tidak Hadir']); // 5. Konfirmasi Kehadiran Sabtu, 21 Nov 2026
            $table->text('special_notes')->nullable(); // 6. Informasi khusus untuk tim psikolog (opsional bagi yang hadir)
            $table->boolean('observation_consent')->default(false); // 7. Persetujuan Observasi (wajib bagi yang hadir)
            $table->text('absence_reason')->nullable(); // 8. Alasan berhalangan hadir (wajib bagi yang tidak hadir)
            $table->boolean('statement_confirmed')->default(true); // 9. Pernyataan Konfirmasi membaca ketentuan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_screenings');
    }
};