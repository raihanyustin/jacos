<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Contoh: Preschool (P1 & P2)
            $table->string('subtitle'); // Contoh: Preschool Class • Early Sensory & Faith Foundation
            $table->string('age_badge'); // Contoh: Ages 2.5 – 4 Years
            $table->string('status_badge')->default('Open Enrollment'); // Open Enrollment / Academic Year 2027/2028
            $table->string('category_label')->default('Preschool Class'); // Label di pojok kiri bawah gambar
            $table->text('description');
            $table->string('schedule')->nullable(); // Contoh: Monday – Friday (08:00 – 11:00 WIB)
            $table->json('highlights')->nullable(); // Poin-poin keunggulan di kartu & modal
            $table->string('image')->nullable();
            $table->boolean('is_featured_dark')->default(false); // True untuk kartu Primary School (tema gelap/emas)
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};