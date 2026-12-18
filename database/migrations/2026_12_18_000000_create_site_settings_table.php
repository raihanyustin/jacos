<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value')->nullable();
            $table->timestamps();
        });

        // Keyword awal untuk meta keywords di semua halaman (bisa diubah di admin: SEO Keywords).
        DB::table('site_settings')->insert([
            'key'        => 'seo_keywords',
            'value'      => json_encode([
                'Embun Pagi Islamic School',
                'EPIS',
                'Jakarta Islamic School',
                'JISc',
                'Global Islamic School Jakarta',
                'GIS Jakarta',
                'SD Islam Al Azhar 6 Jakapermai',
                'Kinderfield Duren Sawit',
                'Kinderfield Highfield Duren Sawit',
                'SDIT Ibnu Sina Jakarta',
                'IBSI School',
                'Kids Republic School',
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
