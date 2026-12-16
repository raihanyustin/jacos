<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menyamakan struktur database repo dengan server production.
 *
 * Kolom & tabel di bawah ini sudah dipakai kode (model, form admin, halaman publik)
 * tetapi sebelumnya dibuat langsung di database server tanpa migration.
 *
 * Aman dijalankan di database mana pun: setiap tabel/kolom hanya dibuat jika BELUM ada,
 * jadi di production (yang sudah punya kolomnya) migration ini tidak mengubah apa-apa.
 *
 * Tipe kolom disusun dari kode; cocokkan dengan schema production jika sudah tersedia.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---------------------------------------------------------------
        // Gelombang screening (dipakai halaman /screening & admin Screening Setting)
        // ---------------------------------------------------------------
        if (! Schema::hasTable('screening_settings')) {
            Schema::create('screening_settings', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->boolean('is_open')->default(false);
                $table->date('event_date')->nullable();
                $table->string('event_date_text')->nullable();       // diisi otomatis dari event_date
                $table->string('location_text')->nullable();
                $table->unsignedInteger('seat_quota')->default(0);   // = preschool_quota + primary_quota
                $table->unsignedInteger('preschool_quota')->default(0);
                $table->unsignedInteger('primary_quota')->default(0);
                $table->dateTime('confirmation_deadline')->nullable();
                $table->string('deadline_short')->nullable();         // diisi otomatis dari confirmation_deadline
                $table->string('deadline_full')->nullable();          // diisi otomatis dari confirmation_deadline
                $table->text('box_b_primary_info')->nullable();
                $table->text('box_b_preschool_info')->nullable();
                $table->text('box_b_important_note')->nullable();
                $table->text('box_d_rules')->nullable();              // satu aturan per baris
                $table->timestamps();
            });
        }

        $this->addMissingColumns('student_screenings', [
            'screening_setting_id' => fn (Blueprint $t) => $t->unsignedBigInteger('screening_setting_id')->nullable()->index(),
            'selected_session'     => fn (Blueprint $t) => $t->string('selected_session')->nullable(),
        ]);

        // ---------------------------------------------------------------
        // Berita: slug, gambar, konten, tag, SEO, FAQ
        // ---------------------------------------------------------------
        $this->addMissingColumns('news', [
            'slug'                => fn (Blueprint $t) => $t->string('slug')->nullable()->unique(),
            'image_alt'           => fn (Blueprint $t) => $t->string('image_alt')->nullable(),
            'image_caption'       => fn (Blueprint $t) => $t->string('image_caption', 500)->nullable(),
            'content'             => fn (Blueprint $t) => $t->longText('content')->nullable(),
            'reading_time'        => fn (Blueprint $t) => $t->unsignedInteger('reading_time')->nullable(),
            'tags'                => fn (Blueprint $t) => $t->json('tags')->nullable(),
            'meta_title'          => fn (Blueprint $t) => $t->string('meta_title')->nullable(),
            'meta_description'    => fn (Blueprint $t) => $t->text('meta_description')->nullable(),
            'focus_keyword'       => fn (Blueprint $t) => $t->string('focus_keyword')->nullable(),
            'secondary_keywords'  => fn (Blueprint $t) => $t->json('secondary_keywords')->nullable(),
            'og_title'            => fn (Blueprint $t) => $t->string('og_title')->nullable(),
            'og_description'      => fn (Blueprint $t) => $t->text('og_description')->nullable(),
            'twitter_title'       => fn (Blueprint $t) => $t->string('twitter_title')->nullable(),
            'twitter_description' => fn (Blueprint $t) => $t->text('twitter_description')->nullable(),
            'faqs'                => fn (Blueprint $t) => $t->json('faqs')->nullable(),
        ]);

        // ---------------------------------------------------------------
        // Booking Open House: data anak tambahan dari form /open-house
        // ---------------------------------------------------------------
        $this->addMissingColumns('open_house_bookings', [
            'child_dob' => fn (Blueprint $t) => $t->date('child_dob')->nullable(),
            'school'    => fn (Blueprint $t) => $t->string('school')->nullable(),
            'domicile'  => fn (Blueprint $t) => $t->string('domicile')->nullable(),
        ]);
    }

    /**
     * Sengaja tidak menghapus apa pun: kolom & tabel ini berisi data production.
     */
    public function down(): void
    {
        //
    }

    /**
     * @param  array<string, callable(Blueprint): mixed>  $columns
     */
    private function addMissingColumns(string $table, array $columns): void
    {
        foreach ($columns as $name => $define) {
            if (! Schema::hasColumn($table, $name)) {
                Schema::table($table, fn (Blueprint $t) => $define($t));
            }
        }
    }
};
