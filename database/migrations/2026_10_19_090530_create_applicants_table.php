<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();
            $table->string('child_name');
            $table->string('child_age');
            $table->string('parent_name');
            $table->string('phone');
            $table->string('program_level'); // Preschool (P1 & P2), Kindergarten (K1 & K2), Primary School
            $table->string('stage')->default('Stage One: Application & Assessment');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};