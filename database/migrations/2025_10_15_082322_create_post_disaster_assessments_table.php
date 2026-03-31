<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Migration untuk tabel post_disaster_assessments
     * Menyimpan hasil checklist penilaian kerusakan dan kerugian dari laporan pasca bencana
     * Merupakan hasil pengisian form checklist oleh tim lapangan atau admin
     */
    public function up(): void
    {
        Schema::create('post_disaster_assessments', function (Blueprint $table) {
            $table->id();

            // Relasi ke laporan pasca bencana
            $table->foreignId('post_disaster_report_id')
                ->constrained('post_disaster_reports')
                ->onDelete('cascade')
                ->comment('Laporan pasca bencana yang dinilai');

            // Relasi ke indikator kerusakan/kerugian
            $table->foreignId('indicator_id')
                ->constrained('damage_indicators')
                ->onDelete('cascade')
                ->comment('Indikator yang dicek');

            // Tipe penilaian (duplikasi untuk query cepat)
            $table->enum('type', ['kerusakan', 'kerugian'])
                ->comment('Tipe penilaian: kerusakan atau kerugian');

            // Status checklist
            $table->boolean('is_checked')
                ->default(false)
                ->comment('Apakah indikator ini tercentang/berlaku');

            // Tingkat kerusakan (untuk tipe kerusakan)
            $table->enum('damage_level', ['ringan', 'sedang', 'berat'])
                ->nullable()
                ->comment('Tingkat kerusakan (hanya untuk tipe kerusakan)');

            // Kuantitas dan harga
            $table->decimal('quantity', 15, 2)
                ->nullable()
                ->comment('Jumlah/kuantitas item yang rusak');

            $table->decimal('unit_price', 15, 2)
                ->nullable()
                ->comment('Harga per unit (Rp)');

            // Nilai total kerusakan/kerugian
            $table->decimal('value', 15, 2)
                ->nullable()
                ->comment('Nilai total kerusakan/kerugian (Rp) - bisa auto calculated atau manual input');

            // Catatan tambahan
            $table->text('notes')
                ->nullable()
                ->comment('Catatan/keterangan tambahan dari tim lapangan');

            // Audit fields
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang membuat assessment');

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang terakhir mengupdate assessment');

            $table->timestamps();
            $table->softDeletes();

            // Indexes untuk performa query
            $table->index('post_disaster_report_id');
            $table->index('indicator_id');
            $table->index('type');
            $table->index('is_checked');

            // Composite index untuk query kombinasi
            $table->index(['post_disaster_report_id', 'indicator_id'], 'idx_report_indicator');
            $table->index(['post_disaster_report_id', 'type'], 'idx_report_type');

            // Unique constraint agar tidak ada duplikasi indicator per report
            $table->unique(['post_disaster_report_id', 'indicator_id'], 'unique_report_indicator');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_assessments');
    }
};
