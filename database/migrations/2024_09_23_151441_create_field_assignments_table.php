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
        Schema::create('field_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained('disaster_reports')->onDelete('cascade');
            $table->foreignId('team_leader')->constrained('users')->onDelete('cascade');
            $table->string('name');
            $table->json('team_member')->nullable();
            $table->string('equipment_description')->nullable();
            $table->text('feedback_report')->nullable();
            $table->enum('status', ['process', 'finish'])->default('process');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('field_assignments');
    }
};
