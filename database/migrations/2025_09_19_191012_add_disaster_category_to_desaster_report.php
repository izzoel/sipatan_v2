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
        Schema::table('disaster_reports', function (Blueprint $table) {
            $table->foreignId('disaster_category_id')
                  ->nullable()
                  ->constrained('disaster_categories')
                  ->onDelete('set null')
                  ->after('tim_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disaster_reports', function (Blueprint $table) {
            $table->dropForeign(['disaster_category_id']);
            $table->dropColumn('disaster_category_id');
        });
    }
};
