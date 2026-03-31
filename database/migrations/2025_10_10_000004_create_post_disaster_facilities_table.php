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
        Schema::create('post_disaster_facilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subsector_id')->constrained('post_disaster_subsectors')->onDelete('cascade')->comment('Parent subsector');
            $table->string('name', 150)->comment('Facility name (sarana)');
            $table->text('description')->nullable()->comment('Facility description');
            $table->timestamps();

            $table->index('subsector_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_facilities');
    }
};
