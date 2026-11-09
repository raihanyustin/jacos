<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('open_house_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('level');
            $table->date('event_date');
            $table->string('event_time');
            $table->string('location')->default('Auditorium Utama JACOS, Duren Sawit');
            $table->unsignedInteger('total_seats')->default(40);
            $table->unsignedInteger('max_seats_per_booking')->default(2);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('open_house_sessions');
    }
};