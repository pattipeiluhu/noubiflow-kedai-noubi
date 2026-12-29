<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('cash_flows')) {
            return;
        }

        if (! Schema::hasColumn('cash_flows', 'purchase_id')) {
            Schema::table('cash_flows', function (Blueprint $table) {
                $table->foreignId('purchase_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('purchases')
                    ->nullOnDelete();
            });
        }

        $indexExists = DB::selectOne(
            "SHOW INDEX FROM `cash_flows` WHERE `Key_name` = 'cash_flows_purchase_id_unique'"
        );

        if (! $indexExists) {
            Schema::table('cash_flows', function (Blueprint $table) {
                $table->unique('purchase_id', 'cash_flows_purchase_id_unique');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('cash_flows') || ! Schema::hasColumn('cash_flows', 'purchase_id')) {
            return;
        }

        Schema::table('cash_flows', function (Blueprint $table) {
            try {
                $table->dropUnique(['purchase_id']);
            } catch (\Throwable $e) {
                // Abaikan jika index unique tidak ada
            }

            try {
                $table->dropConstrainedForeignId('purchase_id');
            } catch (\Throwable $e) {
                // Abaikan jika foreign key tidak ada
            }
        });
    }
};