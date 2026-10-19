<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('summit'); // summit atau leadership
            $table->string('badge')->default('Education Summit'); // Label badge emas/biru
            $table->date('published_at');
            $table->string('location')->nullable()->default('UI Salemba Campus');
            $table->boolean('is_featured')->default(false);
            $table->string('image')->nullable();
            $table->text('excerpt');
            $table->longText('body'); // Isi lengkap artikel untuk pop-up Read More
            $table->string('external_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};