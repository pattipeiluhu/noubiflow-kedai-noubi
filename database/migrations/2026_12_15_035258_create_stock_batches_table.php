<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_code', 50)->unique();
            $table->foreignId('raw_material_id')->constrained('raw_materials')->cascadeOnDelete();
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->nullOnDelete();
            $table->date('received_date');
            $table->date('expired_date')->nullable();
            $table->decimal('initial_qty', 12, 2);
            $table->decimal('remaining_qty', 12, 2);
            $table->decimal('unit_cost', 14, 2)->default(0);
            $table->timestamps();

            $table->index(['raw_material_id', 'received_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_batches');
    }
};