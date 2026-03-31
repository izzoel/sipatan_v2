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
        Schema::table('logistic_transactions', function (Blueprint $table) {
            // Change reference_id from bigInteger to string
            $table->string('reference_id', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logistic_transactions', function (Blueprint $table) {
            // Revert back to bigInteger
            $table->bigInteger('reference_id')->nullable()->change();
        });
    }
};
