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
        Schema::table('disaster_identifications', function (Blueprint $table) {
            $table->dropColumn('victims');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disaster_identifications', function (Blueprint $table) {
            $table->json('victims')->nullable()->comment('Array of victim data: nik,name,age,gender,condition,needs')->after('chronology');
        });
    }
};
