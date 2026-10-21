<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('admin_name');
            $table->string('action'); // Contoh: Menambahkan, Mengubah, Menghapus
            $table->string('module'); // Contoh: News, Programs, Career, dll.
            $table->text('description'); // Contoh: Admin A menambahkan News: "Jakarta Education Summit..."
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};