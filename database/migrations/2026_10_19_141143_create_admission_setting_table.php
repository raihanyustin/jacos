<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admission_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow')->default('JACOS Admission 2027');
            $table->string('heading')->default('ONLINE SCHOOL ADMISSION 2026/2027');
            $table->text('description');
            $table->string('apply_url')->default('https://jacos.sch.id/connect/');
            $table->string('contact_whatsapp')->default('6282140000477');
            $table->json('stages'); // Menyimpan daftar Stage (Bisa diubah & ditambah sesuka hati!)
            $table->string('brochure_file')->nullable(); // File PDF brosur
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_settings');
    }
};