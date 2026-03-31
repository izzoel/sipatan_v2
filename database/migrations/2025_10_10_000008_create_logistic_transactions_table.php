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
        Schema::create('logistic_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logistics_item_id')->constrained('logistics_items')->onDelete('cascade')->comment('Related logistics item');
            $table->enum('type', ['in', 'out'])->comment('Transaction type: in (stock addition) or out (stock deduction)');
            $table->integer('quantity')->comment('Quantity of transaction');
            $table->decimal('unit_price', 12, 2)->nullable()->comment('Price per unit');
            $table->decimal('total_price', 14, 2)->nullable()->comment('Total price (quantity * unit_price)');
            $table->string('reference_type', 50)->nullable()->comment('Type: post_disaster_report, disaster_report, donation, etc');
            $table->bigInteger('reference_id')->nullable()->comment('ID of related reference');
            $table->text('note')->nullable()->comment('Transaction notes');
            $table->json('proof_images')->nullable()->comment('Array of proof image URLs');
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade')->comment('User who created transaction');
            $table->timestamps();

            $table->index('logistics_item_id');
            $table->index('type');
            $table->index(['reference_type', 'reference_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('logistic_transactions');
    }
};
