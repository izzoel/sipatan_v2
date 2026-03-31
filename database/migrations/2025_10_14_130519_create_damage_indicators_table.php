<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Migration untuk tabel damage_indicators
     * Menyimpan template indikator kerusakan berdasarkan standar BNPB No. 5 Tahun 2017
     * Indikator ini dapat digunakan sebagai checklist untuk setiap laporan pasca bencana
     */
    public function up(): void
    {
        Schema::create('damage_indicators', function (Blueprint $table) {
            $table->id();

            // Relasi ke sektor, subsektor, sarana, dan prasarana
            // Menentukan konteks indikator kerusakan
            $table->foreignId('sector_id')
                ->constrained('post_disaster_sectors')
                ->onDelete('cascade')
                ->comment('Sektor terkait (misal: Perumahan, Pendidikan)');

            $table->foreignId('subsector_id')
                ->nullable()
                ->constrained('post_disaster_subsectors')
                ->onDelete('set null')
                ->comment('Subsektor terkait (opsional)');

            $table->foreignId('facility_id')
                ->nullable()
                ->constrained('post_disaster_facilities')
                ->onDelete('set null')
                ->comment('Sarana terkait (opsional)');

            $table->foreignId('infrastructure_id')
                ->nullable()
                ->constrained('post_disaster_infrastructures')
                ->onDelete('set null')
                ->comment('Prasarana terkait (opsional)');

            // Detail indikator kerusakan
            $table->string('component', 255)->comment('Nama komponen yang dicek (contoh: Pondasi, Dinding, Atap)');
            $table->text('description')->comment('Deskripsi detail indikator kerusakan');

            // Tingkat kerusakan default dan bobot
            $table->enum('default_severity', ['ringan', 'sedang', 'berat'])
                ->nullable()
                ->comment('Tingkat kerusakan default/bawaan');

            $table->integer('weight')
                ->nullable()
                ->comment('Bobot kerusakan dalam persen (%)');

            // Audit fields
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang membuat indikator');

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null')
                ->comment('User yang terakhir mengupdate indikator');

            $table->timestamps();

            // Indexes untuk performa query
            $table->index('sector_id');
            $table->index('subsector_id');
            $table->index('facility_id');
            $table->index('infrastructure_id');
            $table->index(['sector_id', 'subsector_id'], 'idx_sector_subsector');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('damage_indicators');
    }
};
