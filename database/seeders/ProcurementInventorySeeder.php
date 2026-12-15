<?php

namespace Database\Seeders;

use App\Models\Purchase;
use App\Models\RawMaterial;
use App\Models\StockBatch;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class ProcurementInventorySeeder extends Seeder
{
    public function run(): void
    {
        $nelayan = Supplier::updateOrCreate(
            ['name' => 'Nelayan Pantai Kenjeran - Pak Slamet'],
            [
                'supplier_type' => 'nelayan_lokal',
                'phone' => '081234567801',
                'address' => 'Kawasan Pesisir Kenjeran, Surabaya',
                'notes' => 'Pasokan ikan tenggiri segar harian',
            ]
        );

        $supplierUmum = Supplier::updateOrCreate(
            ['name' => 'CV Sumber Tepung Nusantara'],
            [
                'supplier_type' => 'supplier_umum',
                'phone' => '081234567802',
                'address' => 'Jl. Margomulyo No. 45, Surabaya',
                'notes' => 'Pasokan sagu tani, bawang, dan bumbu kering',
            ]
        );

        $tenggiri = RawMaterial::updateOrCreate(
            ['code' => 'BB-001'],
            [
                'name' => 'Ikan Tenggiri Giling',
                'unit' => 'kg',
                'safety_stock' => 5.00,
                'reorder_point' => 10.00,
            ]
        );

        $sagu = RawMaterial::updateOrCreate(
            ['code' => 'BB-002'],
            [
                'name' => 'Sagu Tani',
                'unit' => 'kg',
                'safety_stock' => 8.00,
                'reorder_point' => 15.00,
            ]
        );

        $purchase1 = Purchase::updateOrCreate(
            ['invoice_number' => 'INV-NB-20261210-01'],
            [
                'supplier_id' => $nelayan->id,
                'purchase_date' => '2026-12-10',
                'total_amount' => 450000.00,
                'notes' => 'Batch pertama ikan tenggiri untuk pempek & tekwan',
            ]
        );

        $purchase2 = Purchase::updateOrCreate(
            ['invoice_number' => 'INV-NB-20261213-02'],
            [
                'supplier_id' => $supplierUmum->id,
                'purchase_date' => '2026-12-13',
                'total_amount' => 360000.00,
                'notes' => 'Pembelian sagu tani dan tambahan stok',
            ]
        );

        StockBatch::updateOrCreate(
            ['batch_code' => 'BATCH-TNG-001'],
            [
                'raw_material_id' => $tenggiri->id,
                'purchase_id' => $purchase1->id,
                'received_date' => '2026-12-10',
                'expired_date' => '2026-12-18',
                'initial_qty' => 10.00,
                'remaining_qty' => 4.00,
                'unit_cost' => 45000.00,
            ]
        );

        StockBatch::updateOrCreate(
            ['batch_code' => 'BATCH-SGU-001'],
            [
                'raw_material_id' => $sagu->id,
                'purchase_id' => $purchase2->id,
                'received_date' => '2026-12-13',
                'expired_date' => '2026-06-13',
                'initial_qty' => 20.00,
                'remaining_qty' => 18.00,
                'unit_cost' => 18000.00,
            ]
        );
    }
}