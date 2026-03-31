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
        Schema::create('logistics_items', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->comment('Unique item code');
            $table->string('name', 255)->comment('Item name');
            $table->string('unit', 50)->comment('Unit of measurement (pcs, box, liter, etc)');
            $table->integer('initial_stock')->default(0)->comment('Initial stock quantity');
            $table->integer('current_stock')->default(0)->comment('Current available stock');
            $table->integer('min_stock')->default(0)->comment('Minimum stock threshold');
            $table->date('expired_date')->nullable()->comment('Expiration date if applicable');
            $table->text('description')->nullable()->comment('Item description');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            $table->index('code');
            $table->index('expired_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistics_items');
    }
};
