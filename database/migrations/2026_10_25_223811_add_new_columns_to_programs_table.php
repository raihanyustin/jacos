<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            // Mengecek dan menambahkan kolom satu per satu jika belum ada
            if (!Schema::hasColumn('programs', 'name')) {
                $table->string('name')->after('id')->nullable();
            }
            if (!Schema::hasColumn('programs', 'subtitle')) {
                $table->string('subtitle')->nullable();
            }
            if (!Schema::hasColumn('programs', 'age_range')) {
                $table->string('age_range')->nullable();
            }
            if (!Schema::hasColumn('programs', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('programs', 'image')) {
                $table->string('image')->nullable();
            }
            if (!Schema::hasColumn('programs', 'sort_order')) {
                $table->integer('sort_order')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $columnsToDrop = [];
            foreach (['name', 'subtitle', 'age_range', 'description', 'image', 'sort_order'] as $col) {
                if (Schema::hasColumn('programs', $col)) {
                    $columnsToDrop[] = $col;
                }
            }
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};