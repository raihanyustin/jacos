<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan kolom publisher dan ubah published_at menjadi datetime di tabel news
        Schema::table('news', function (Blueprint $table) {
            if (!Schema::hasColumn('news', 'publisher')) {
                $table->string('publisher')->nullable()->after('category');
            }
            $table->dateTime('published_at')->nullable()->change();
        });

        // 2. Buat tabel website_analytics untuk melacak Page Views & Klik Tombol (Apply Now / Contact Us)
        if (!Schema::hasTable('website_analytics')) {
            Schema::create('website_analytics', function (Blueprint $table) {
                $table->id();
                $table->string('event_type')->default('page_view'); // 'page_view' atau 'button_click'
                $table->string('page_name')->nullable(); // Home, Programs, News, Career, Admission, Individuality
                $table->string('page_path')->nullable();
                $table->string('button_name')->nullable(); // 'Apply Now' atau 'Contact Us'
                $table->string('ip_address', 45)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('news', 'publisher')) {
            Schema::table('news', function (Blueprint $table) {
                $table->dropColumn('publisher');
            });
        }
        Schema::dropIfExists('website_analytics');
    }
};