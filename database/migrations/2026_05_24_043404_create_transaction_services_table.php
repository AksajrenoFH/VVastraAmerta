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
        // 1. Create transaction_services pivot table
        Schema::create('transaction_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        // 2. Migrate existing transaction data to pivot table
        DB::statement("
            INSERT INTO transaction_services (transaction_id, service_id, quantity, price, created_at, updated_at)
            SELECT 
                t.id, 
                t.service_id, 
                t.weight, 
                COALESCE((SELECT price FROM services s WHERE s.id = t.service_id), ROUND(t.total_price / t.weight, 2)),
                COALESCE(t.created_at, CURRENT_TIMESTAMP), 
                COALESCE(t.updated_at, CURRENT_TIMESTAMP)
            FROM transactions t
        ");

        // 3. Drop columns from transactions
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn(['service_id', 'weight']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Re-add columns to transactions (nullable first so we can populate them)
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('service_id')->nullable()->constrained()->cascadeOnDelete();
            $table->integer('weight')->default(1);
        });

        // 2. Restore data from pivot table back to transactions table (pick first service)
        DB::statement("
            UPDATE transactions t
            SET 
                t.service_id = (SELECT ts.service_id FROM transaction_services ts WHERE ts.transaction_id = t.id LIMIT 1),
                t.weight = COALESCE((SELECT ts.quantity FROM transaction_services ts WHERE ts.transaction_id = t.id LIMIT 1), 1)
        ");

        // 3. Drop pivot table
        Schema::dropIfExists('transaction_services');
    }
};
