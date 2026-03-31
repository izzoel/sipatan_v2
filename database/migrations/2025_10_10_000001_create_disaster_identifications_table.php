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
        Schema::create('disaster_identifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('disaster_report_id')->constrained('disaster_reports')->onDelete('cascade')->comment('Link to disaster report');
            $table->foreignId('disaster_category_id')->nullable()->constrained('disaster_categories')->onDelete('set null')->comment('Category of disaster');
            $table->date('date')->comment('Date of identification');
            $table->time('time')->nullable()->comment('Time of identification');
            $table->string('location_name', 255)->comment('Address/location name');
            $table->string('latitude', 50)->nullable()->comment('GPS latitude');
            $table->string('longitude', 50)->nullable()->comment('GPS longitude');
            $table->text('cause')->nullable()->comment('Cause of disaster');
            $table->text('chronology')->nullable()->comment('Chronology of events');
            // $table->json('victims')->nullable()->comment('Array of victim data: nik,name,age,gender,condition,needs');
            $table->json('damages')->nullable()->comment('Structured damage summary');
            $table->decimal('losses', 15, 2)->nullable()->comment('Estimated monetary loss');
            $table->text('actions_taken')->nullable()->comment('Actions already taken');
            $table->text('urgent_needs')->nullable()->comment('Urgent needs description');
            $table->json('attachments')->nullable()->comment('Array of image URLs');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null')->comment('User/tim who created');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null')->comment('User who last updated');
            $table->timestamps();
            $table->softDeletes();

            // Indexes for better query performance
            $table->index('disaster_report_id');
            $table->index('created_by');
            $table->index('date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disaster_identifications');
    }
};
