<?php

namespace Database\Seeders;

use App\Models\CashFlow;
use App\Models\Purchase;
use Illuminate\Database\Seeder;

class CashFlowSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Sinkronkan pengeluaran pembelian bahan baku (anti-double counting)
        Purchase::query()->each(function (Purchase $purchase) {
            CashFlow::updateOrCreate(
                ['purchase_id' => $purchase->id],
                [
                    'reference_code' => 'CF-PUR-' . $purchase->invoice_number,
                    'transaction_date' => $purchase->purchase_date,
                    'type' => 'outflow',
                    'category' => 'belanja_bahan_baku',
                    'amount' => $purchase->total_amount,
                    'payment_method' => 'transfer',
                    'notes' => 'Sinkron otomatis dari nota ' . $purchase->invoice_number,
                ]
            );
        });

        // 2. Contoh arus kas masuk (omset menu & batch PO)
        $samples = [
            [
                'reference_code' => 'CF-NB-20261214-01',
                'transaction_date' => '2026-12-14',
                'type' => 'inflow',
                'category' => 'penjualan_preorder',
                'amount' => 1150000.00,
                'payment_method' => 'transfer',
                'menu_name' => 'Pempek Kapal Selam',
                'preorder_batch_code' => 'PO-NB-01',
                'notes' => 'Rekap batch PO pertama Kedai Noubi',
            ],
            [
                'reference_code' => 'CF-NB-20261215-02',
                'transaction_date' => '2026-12-15',
                'type' => 'inflow',
                'category' => 'penjualan_preorder',
                'amount' => 680000.00,
                'payment_method' => 'qris',
                'menu_name' => 'Frozen Vacuum Pack',
                'preorder_batch_code' => 'PO-NB-02',
                'notes' => 'Penjualan paket frozen',
            ],
        ];

        foreach ($samples as $row) {
            CashFlow::updateOrCreate(
                ['reference_code' => $row['reference_code']],
                $row
            );
        }
    }
}
