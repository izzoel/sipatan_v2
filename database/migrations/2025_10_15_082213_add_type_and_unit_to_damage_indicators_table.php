<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom type (kerusakan/kerugian) dan unit ke tabel damage_indicators
     * Untuk mendukung fitur penilaian kerusakan dan kerugian sesuai BNPB
     */
    public function up(): void
    {
        Schema::table('damage_indicators', function (Blueprint $table) {
            // Tambah kolom type untuk membedakan indikator kerusakan dan kerugian
            $table->enum('type', ['kerusakan', 'kerugian'])
                ->default('kerusakan')
                ->after('description')
                ->comment('Tipe indikator: kerusakan atau kerugian');

            // Tambah kolom unit untuk satuan (m2, pcs, unit, dll)
            $table->string('unit', 50)
                ->nullable()
                ->after('weight')
                ->comment('Satuan untuk indikator (m2, pcs, unit, dll)');

            // Tambah index untuk performa query berdasarkan type
            $table->index(['sector_id', 'type'], 'idx_sector_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('damage_indicators', function (Blueprint $table) {
            // Drop index dulu sebelum drop kolom
            $table->dropIndex('idx_sector_type');

            // Drop kolom
            $table->dropColumn(['type', 'unit']);
        });
    }
};
