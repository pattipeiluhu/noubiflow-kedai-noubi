<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('category', 30);
            $t->text('description')->nullable();
            $t->decimal('price', 12, 2);
            $t->string('photo_path')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('po_batches', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->dateTime('open_at');
            $t->dateTime('close_at');
            $t->date('delivery_date');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('po_batch_product', function (Blueprint $t) {
            $t->id();
            $t->foreignId('po_batch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('quota');
            $t->unique(['po_batch_id', 'product_id']);
        });
        Schema::create('delivery_zones', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('type', 20); // lokal | luar_kota
            $t->decimal('fee', 12, 2)->default(0);
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->foreignId('po_batch_id')->constrained();
            $t->foreignId('delivery_zone_id')->nullable()->constrained();
            $t->string('customer_name', 100);
            $t->string('phone', 20);
            $t->text('address')->nullable();
            $t->decimal('subtotal', 14, 2);
            $t->decimal('shipping_fee', 12, 2)->default(0);
            $t->decimal('total', 14, 2);
            $t->string('status', 30)->default('menunggu_pembayaran');
            $t->string('payment_proof_path')->nullable();
            $t->timestamps();
        });
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('qty');
            $t->decimal('price', 12, 2);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['order_items', 'orders', 'delivery_zones', 'po_batch_product', 'po_batches', 'products'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
