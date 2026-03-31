<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create logistic_transaction_items table
        Schema::create('logistic_transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('logistic_transaction_id')
                ->constrained('logistic_transactions')
                ->onDelete('cascade')
                ->comment('ID of parent transaction');
            $table->foreignId('logistics_item_id')
                ->constrained('logistics_items')
                ->onDelete('cascade')
                ->comment('Related logistics item');
            $table->integer('quantity')->comment('Quantity of item');
            $table->decimal('unit_price', 12, 2)->nullable()->comment('Price per unit');
            $table->decimal('total_price', 14, 2)->nullable()->comment('Total price (quantity * unit_price)');
            $table->timestamps();

            $table->index('logistic_transaction_id');
            $table->index('logistics_item_id');
        });

        // Migrate existing data from logistic_transactions to logistic_transaction_items
        // Only migrate records that have logistics_item_id (existing single-item transactions)
        DB::statement("
            INSERT INTO logistic_transaction_items
                (logistic_transaction_id, logistics_item_id, quantity, unit_price, total_price, created_at, updated_at)
            SELECT
                id,
                logistics_item_id,
                quantity,
                unit_price,
                total_price,
                created_at,
                updated_at
            FROM logistic_transactions
            WHERE logistics_item_id IS NOT NULL
        ");

        // Make old columns nullable for backward compatibility
        // Don't drop them yet, in case rollback is needed
        Schema::table('logistic_transactions', function (Blueprint $table) {
            $table->foreignId('logistics_item_id')
                ->nullable()
                ->change();
            $table->integer('quantity')
                ->nullable()
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore data back to logistic_transactions if needed
        DB::statement("
            UPDATE logistic_transactions lt
            INNER JOIN logistic_transaction_items lti ON lt.id = lti.logistic_transaction_id
            SET
                lt.logistics_item_id = lti.logistics_item_id,
                lt.quantity = lti.quantity,
                lt.unit_price = lti.unit_price,
                lt.total_price = lti.total_price
            WHERE lti.id IN (
                SELECT MIN(id)
                FROM logistic_transaction_items
                GROUP BY logistic_transaction_id
            )
        ");

        // Drop the new table
        Schema::dropIfExists('logistic_transaction_items');

        // Restore columns to NOT NULL if needed (optional, depends on your preference)
        Schema::table('logistic_transactions', function (Blueprint $table) {
            $table->foreignId('logistics_item_id')
                ->nullable(false)
                ->change();
            $table->integer('quantity')
                ->nullable(false)
                ->change();
        });
    }
};
