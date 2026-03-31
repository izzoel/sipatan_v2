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
            $table->decimal('damage_multiplier', 15, 2)->default(1000)->after('damage_weight')
                ->comment('Nilai pengali untuk perhitungan kerusakan (default: 1000)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('post_disaster_assessments', function (Blueprint $table) {
            $table->dropColumn('damage_multiplier');
        });
    }
};
