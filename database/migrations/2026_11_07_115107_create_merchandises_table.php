<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('merchandises', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // T-Shirt, Hoodie, Sweater, Cap, Stickers
            $table->unsignedBigInteger('price')->default(0);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('ecommerce_url'); // Link direct ke Shopee / Tokopedia / E-Commerce
            $table->string('badge')->nullable(); // Contoh: Best Seller, New Release, Limited
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('merchandises');
    }
};