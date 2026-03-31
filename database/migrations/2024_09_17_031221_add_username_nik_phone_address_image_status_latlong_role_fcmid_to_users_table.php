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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('name');
            $table->string('nik')->after('email');
            $table->string('phone')->after('password');
            $table->text('address')->after('phone');
            $table->string('rt')->nullable()->after('address');
            $table->string('rw')->nullable()->after('rt');
            $table->foreignId('subdistrict_id')->nullable()->constrained('subdistricts')->onDelete('cascade')->after('rw');
            $table->foreignId('village_id')->nullable()->constrained('villages')->onDelete('cascade')->after('district_id');
            $table->string('latlong')->nullable()->after('village_id');
            $table->enum('status', ['people', 'member', 'leader'])->nullable()->after('latlong');
            $table->enum('roles', ['user', 'admin', 'super_admin', 'tim'])->default('user');
            $table->string('image')->nullable()->after('roles');
            $table->string('fcm_id')->nullable()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['subdistrict_id']);
            $table->dropForeign(['village_id']);

            $table->dropColumn('username');
            $table->dropColumn('nik');
            $table->dropColumn('phone');
            $table->dropColumn('address');
            $table->dropColumn('rt');
            $table->dropColumn('rw');
            $table->dropColumn('subdistrict_id');
            $table->dropColumn('village_id');
            $table->dropColumn('status');
            $table->dropColumn('latlong');
            $table->dropColumn('roles');
            $table->dropColumn('image');
            $table->dropColumn('fcm_id');
        });
    }
};
