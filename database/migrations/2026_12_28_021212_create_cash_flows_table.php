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
        Schema::create('cash_flows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')
                ->nullable()
                ->unique()
                ->constrained('purchases')
                ->nullOnDelete();
            $table->string('reference_code')->unique();
            $table->date('transaction_date');
            $table->string('type', 20); // inflow | outflow
            $table->string('category', 50);
            $table->decimal('amount', 15, 2);
            $table->string('payment_method', 30)->default('cash');
            $table->string('menu_name')->nullable();
            $table->string('preorder_batch_code', 50)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['transaction_date', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_flows');
    }
};
