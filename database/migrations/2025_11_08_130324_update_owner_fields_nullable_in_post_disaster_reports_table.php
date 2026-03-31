<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('post_disaster_reports', function (Blueprint $table) {
            // Ubah kolom authority, owner_nik, dan owner_kk menjadi nullable
            $table->string('authority', 50)->nullable()->change();
            $table->string('owner_nik', 50)->nullable()->change();
            $table->string('owner_kk', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_disaster_reports', function (Blueprint $table) {
            // Kembalikan kolom menjadi NOT NULL
            $table->string('authority', 50)->nullable(false)->change();
            $table->string('owner_nik', 50)->nullable(false)->change();
            $table->string('owner_kk', 50)->nullable(false)->change();
        });
    }
};
