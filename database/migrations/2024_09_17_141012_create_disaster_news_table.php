<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use function Laravel\Prompts\table;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('disaster_news', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('disaster_date');
            $table->string('disaster_location');
            $table->text('sub_description');
            $table->text('description');
            $table->string('news_source');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disaster_news');
    }
};
