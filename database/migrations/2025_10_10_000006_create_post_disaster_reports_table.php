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
        Schema::create('post_disaster_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_title', 255)->comment('Title of post-disaster report');
            $table->foreignId('disaster_report_id')->nullable()->constrained('disaster_reports')->onDelete('set null')->comment('Optional link to original disaster report');
            $table->foreignId('disaster_category_id')->constrained('disaster_categories')->onDelete('cascade')->comment('Disaster category');
            $table->foreignId('sector_id')->constrained('post_disaster_sectors')->onDelete('cascade')->comment('Sector');
            $table->foreignId('subsector_id')->nullable()->constrained('post_disaster_subsectors')->onDelete('set null')->comment('Subsector');
            $table->foreignId('facility_id')->nullable()->constrained('post_disaster_facilities')->onDelete('set null')->comment('Facility/Sarana');
            $table->foreignId('infrastructure_id')->nullable()->constrained('post_disaster_infrastructures')->onDelete('set null')->comment('Infrastructure/Prasarana');
            $table->foreignId('subdistrict_id')->constrained('subdistricts')->onDelete('cascade')->comment('Subdistrict location');
            $table->foreignId('village_id')->constrained('villages')->onDelete('cascade')->comment('Village location');
            $table->enum('authority', ['pusat', 'provinsi', 'kabupaten', 'masyarakat/swasta'])->comment('Authority level');
            $table->string('owner_name', 255)->comment('Owner name');
            $table->string('owner_nik', 50)->comment('Owner NIK');
            $table->string('owner_kk', 50)->comment('Owner KK number');
            $table->decimal('estimated_content_value', 15, 2)->default(0)->comment('Estimated value of building contents');
            $table->string('officer_name', 255)->nullable()->comment('Officer in charge');
            $table->enum('damage_level', ['berat', 'sedang', 'ringan'])->comment('Damage level');
            $table->string('unit', 50)->nullable()->comment('Unit of measurement');
            $table->string('average_size', 100)->nullable()->comment('Average size/quantity');
            $table->decimal('unit_price', 15, 2)->default(0)->comment('Unit price');
            $table->decimal('estimated_damage', 15, 2)->default(0)->comment('Estimated damage cost');
            $table->decimal('estimated_loss', 15, 2)->default(0)->comment('Estimated loss');
            $table->decimal('total_estimated', 15, 2)->default(0)->comment('Total estimated (damage + loss)');
            $table->text('notes')->nullable()->comment('Additional notes');
            $table->json('images')->nullable()->comment('Array of image URLs');
            $table->string('latitude', 50)->nullable()->comment('GPS latitude');
            $table->string('longitude', 50)->nullable()->comment('GPS longitude');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();

            // Indexes for query performance
            $table->index('sector_id');
            $table->index('subsector_id');
            $table->index('subdistrict_id');
            $table->index('disaster_category_id');
            $table->index('damage_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_disaster_reports');
    }
};
