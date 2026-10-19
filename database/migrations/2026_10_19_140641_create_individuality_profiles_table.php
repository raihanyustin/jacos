<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('individuality_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama Siswa atau Guru
            $table->string('role_type')->default('Student'); // Student atau Teacher
            $table->string('tag'); // Contoh: 14/08/2026 atau Tahfiz Al-Qur'an 2026
            $table->string('shape')->default('portrait'); // portrait atau square
            $table->string('grade'); // Contoh: Primary Grade 4 • STEAM Science Gold / Senior Teacher
            $table->string('image')->nullable(); // Foto profil
            $table->text('story'); // Cerita prestasi yang tampil di pop-up modal
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('individuality_profiles');
    }
};