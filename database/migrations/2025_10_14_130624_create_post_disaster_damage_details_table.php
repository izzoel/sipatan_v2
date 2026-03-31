<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Migration untuk tabel post_disaster_damage_details
     * Menyimpan hasil checklist kerusakan aktual dari tim lapangan
     * berdasarkan indikator yang tersedia di tabel damage_indicators
     */
    public function up(): void
    {
        Schema::create('post_disaster_damage_details', function (Blueprint $table) {
            $table->id();

            // Relasi ke laporan pasca bencana
            $table->foreignId('post_disaster_report_id')
                ->constrained('post_disaster_reports')
                ->onDelete('cascade')
                ->comment('Laporan pasca bencana terkait');

            // Relasi ke indikator kerusakan
            $table->foreignId('damage_indicator_id')
                ->constrained('damage_indicators')
                ->onDelete('cascade')
                ->comment('Indikator kerusakan yang dicek');

            // Level kerusakan aktual di lapangan
            $table->enum('damage_level', ['ringan', 'sedang', 'berat'])
                ->comment('Tingkat kerusakan aktual yang ditemukan tim');

            // Nilai finansial kerusakan
            $table->decimal('unit_price', 15, 2)
                ->nullable()
                ->comment('Harga satuan perbaikan/penggantian');

            $table->decimal('total_damage_value', 15, 2)
                ->nullable()
                ->comment('Total nilai kerusakan');

            // Catatan tambahan
            $table->text('notes')
                ->nullable()
                ->comment('Catatan tambahan dari tim lapangan');

            // Audit fields
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang membuat checklist');

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang terakhir mengupdate checklist');

            $table->timestamps();

            // Indexes untuk performa query
            $table->index('post_disaster_report_id');
            $table->index('damage_indicator_id');
            $table->index('damage_level');

            // Unique constraint: satu indikator hanya bisa dicek sekali per laporan
            $table->unique(['post_disaster_report_id', 'damage_indicator_id'], 'unique_report_indicator');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_damage_details');
    }
};
