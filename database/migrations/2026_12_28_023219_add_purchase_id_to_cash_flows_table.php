<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cash_flows', 'purchase_id')) {
            Schema::table('cash_flows', function (Blueprint $table) {
                $table->foreignId('purchase_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('purchases')
                    ->nullOnDelete();

                $table->unique('purchase_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('cash_flows', 'purchase_id')) {
            Schema::table('cash_flows', function (Blueprint $table) {
                $table->dropUnique(['purchase_id']);
                $table->dropConstrainedForeignId('purchase_id');
            });
        }
    }
};