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
            // Drop foreign key constraint terlebih dahulu
            $table->dropForeign(['sub_indicator_id']);

            // Drop unique constraint yang melibatkan sub_indicator_id
            $table->dropUnique('unique_report_indicator_sub');

            // Drop index composite
            $table->dropIndex('idx_assessment_composite');

            // Hapus kolom lama
            $table->dropColumn('sub_indicator_id');

            // Tambah kolom baru sebagai JSON untuk menyimpan array sub_indicator IDs
            $table->json('sub_indicator_ids')
                ->nullable()
                ->after('indicator_id')
                ->comment('Array of sub-indicator IDs (JSON)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_disaster_assessments', function (Blueprint $table) {
            // Hapus kolom JSON
            $table->dropColumn('sub_indicator_ids');

            // Restore kolom lama
            $table->foreignId('sub_indicator_id')
                ->nullable()
                ->after('indicator_id')
                ->constrained('damage_sub_indicators')
                ->nullOnDelete()
                ->comment('FK ke damage_sub_indicators (nullable)');

            // Restore unique constraint
            $table->unique(['post_disaster_report_id', 'indicator_id', 'sub_indicator_id'], 'unique_report_indicator_sub');

            // Restore index
            $table->index(['post_disaster_report_id', 'indicator_id', 'sub_indicator_id'], 'idx_assessment_composite');
        });
    }
};
