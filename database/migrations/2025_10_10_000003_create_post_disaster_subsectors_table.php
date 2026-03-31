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
        Schema::create('post_disaster_subsectors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained('post_disaster_sectors')->onDelete('cascade')->comment('Parent sector');
            $table->string('name', 150)->comment('Subsector name');
            $table->text('description')->nullable()->comment('Subsector description');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('sector_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_subsectors');
    }
};
