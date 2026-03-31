<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Fix unique constraint untuk include sub_indicator_id
     * Agar bisa menyimpan multiple assessments untuk indicator yang sama tapi sub-indicator berbeda
     */
    public function up(): void
    {
        Schema::table('post_disaster_assessments', function (Blueprint $table) {
            // Drop constraint lama yang hanya report_id + indicator_id
            $table->dropUnique('unique_report_indicator');

            // Buat constraint baru dengan report_id + indicator_id + sub_indicator_id
            $table->unique(
                ['post_disaster_report_id', 'indicator_id', 'sub_indicator_id'],
                'unique_report_indicator_sub'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_disaster_assessments', function (Blueprint $table) {
            // Drop constraint baru
            $table->dropUnique('unique_report_indicator_sub');

            // Restore constraint lama (hanya report_id + indicator_id)
            $table->unique(
                ['post_disaster_report_id', 'indicator_id'],
                'unique_report_indicator'
            );
        });
    }
};
