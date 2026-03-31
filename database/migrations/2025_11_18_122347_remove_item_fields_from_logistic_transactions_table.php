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
            // Drop foreign key constraint first
            $table->dropForeign(['logistics_item_id']);

            // Remove columns that are now handled by logistic_transaction_items
            $table->dropColumn([
                'logistics_item_id',
                'quantity',
                'unit_price',
                'total_price'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('logistic_transactions', function (Blueprint $table) {
            // Restore removed columns
            $table->foreignId('logistics_item_id')
                ->nullable()
                ->constrained('logistics_items')
                ->onDelete('cascade')
                ->comment('Related logistics item');
            $table->integer('quantity')->nullable()->comment('Quantity of transaction');
            $table->decimal('unit_price', 12, 2)->nullable()->comment('Price per unit');
            $table->decimal('total_price', 14, 2)->nullable()->comment('Total price (quantity * unit_price)');
        });
    }
};
