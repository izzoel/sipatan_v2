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
        Schema::create('post_disaster_infrastructures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('facility_id')->constrained('post_disaster_facilities')->onDelete('cascade')->comment('Parent facility');
            $table->string('name', 150)->comment('Infrastructure name (prasarana)');
            $table->text('description')->nullable()->comment('Infrastructure description');
            $table->timestamps();

            $table->index('facility_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_infrastructures');
    }
};
