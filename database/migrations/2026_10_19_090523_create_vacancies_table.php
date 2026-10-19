<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Contoh: We’re Hiring Primary Teacher!
            $table->string('department')->default('primary'); // primary, preschool, islamic, admin
            $table->string('department_label')->default('Primary School Department');
            $table->string('location')->default('Duren Sawit, East Jakarta');
            $table->text('intro_description');
            $table->json('requirements'); // Daftar kualifikasi (PGSD, GPA 3.25, dll)
            $table->string('recruitment_email')->default('career@jacos.sch.id');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacancies');
    }
};