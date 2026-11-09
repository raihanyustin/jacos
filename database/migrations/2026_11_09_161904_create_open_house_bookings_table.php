<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('open_house_bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('open_house_session_id')->constrained('open_house_sessions')->cascadeOnDelete();
            $table->string('booking_code')->unique(); // Contoh: OH-JACOS-8492
            $table->string('parent_name');
            $table->string('whatsapp');
            $table->string('email')->nullable();
            $table->string('student_name');
            $table->string('target_level'); // Preschool (P1-P2), Kindergarten (K1-K2), Primary (Grade 1-6)
            $table->string('seat_numbers'); // Contoh: "A1, A2"
            $table->unsignedInteger('seats_count')->default(1);
            $table->string('status')->default('Booked'); // Booked, Confirmed, Attended, Cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('open_house_bookings');
    }
};