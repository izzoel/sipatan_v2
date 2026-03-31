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
        Schema::table('damage_indicators', function (Blueprint $table) {
            // Tambah kolom has_sub_indicators
            $table->boolean('has_sub_indicators')
                ->default(false)
                ->after('description')
                ->comment('Apakah indikator ini memiliki sub-indikator');

            // Rename kolom 'type' menjadi 'measurement_type'
            $table->renameColumn('type', 'measurement_type');

            // Hapus kolom default_severity (tidak diperlukan lagi)
            $table->dropColumn('default_severity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('damage_indicators', function (Blueprint $table) {
            $table->dropColumn('has_sub_indicators');
            $table->renameColumn('measurement_type', 'type');

            // Restore default_severity
            $table->enum('default_severity', ['ringan', 'sedang', 'berat'])
                ->nullable()
                ->after('description');
        });
    }
};
