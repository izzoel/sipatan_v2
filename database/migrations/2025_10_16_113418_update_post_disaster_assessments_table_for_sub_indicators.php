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
        Schema::table('post_disaster_assessments', function (Blueprint $table) {
            // Tambah kolom sub_indicator_id
            $table->foreignId('sub_indicator_id')
                ->nullable()
                ->after('indicator_id')
                ->constrained('damage_sub_indicators')
                ->nullOnDelete()
                ->comment('FK ke damage_sub_indicators (nullable)');

            // Rename kolom 'type' menjadi 'measurement_type'
            $table->renameColumn('type', 'measurement_type');

            // Hapus kolom lama yang tidak diperlukan
            $table->dropColumn(['damage_level', 'quantity', 'unit_price']);

            // Tambah kolom baru untuk kerusakan
            $table->integer('component_count')->nullable()
                ->after('is_checked')
                ->comment('Jumlah komponen rusak (untuk kerusakan)');

            $table->decimal('damage_weight', 5, 2)->nullable()
                ->after('component_count')
                ->comment('Bobot kerusakan % (untuk kerusakan)');

            // Tambah kolom baru untuk kerugian
            $table->decimal('quantity', 10, 2)->nullable()
                ->after('damage_weight')
                ->comment('Jumlah (untuk kerugian)');

            $table->decimal('unit_price', 15, 2)->nullable()
                ->after('quantity')
                ->comment('Harga satuan (untuk kerugian)');

            $table->decimal('duration', 10, 2)->nullable()
                ->after('unit_price')
                ->comment('Durasi (untuk kerugian)');

            $table->string('duration_unit', 20)->nullable()
                ->after('duration')
                ->comment('Unit durasi: hari/bulan/tahun');

            // Update kolom value
            $table->decimal('value', 15, 2)->nullable()->change();

            // Tambah index untuk performa
            $table->index(['post_disaster_report_id', 'indicator_id', 'sub_indicator_id'], 'idx_assessment_composite');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_disaster_assessments', function (Blueprint $table) {
            // Drop foreign key dan kolom sub_indicator_id
            $table->dropForeign(['sub_indicator_id']);
            $table->dropColumn('sub_indicator_id');

            // Rename kembali
            $table->renameColumn('measurement_type', 'type');

            // Restore kolom lama
            $table->enum('damage_level', ['ringan', 'sedang', 'berat'])->nullable();

            // Drop kolom baru
            $table->dropColumn([
                'component_count',
                'damage_weight',
                'duration',
                'duration_unit'
            ]);

            // Drop index
            $table->dropIndex('idx_assessment_composite');
        });
    }
};
