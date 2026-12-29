<?php
namespace Database\Seeders;

use App\Models\{DeliveryZone, PoBatch, Product};
use Illuminate\Database\Seeder;

class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $ids = collect([['Pempek Campur', 'pempek', 25000], ['Tekwan', 'tekwan', 18000], ['Frozen Vacuum Pack', 'frozen', 60000]])
            ->map(fn ($p) => Product::firstOrCreate(['name' => $p[0]], ['category' => $p[1], 'price' => $p[2]])->id);
        $batch = PoBatch::firstOrCreate(['name' => 'PO Contoh'], ['open_at' => now(), 'close_at' => now()->addDays(7), 'delivery_date' => now()->addDays(9)]);
        $batch->products()->syncWithoutDetaching($ids->mapWithKeys(fn ($id) => [$id => ['quota' => 50]])->all());
        DeliveryZone::firstOrCreate(['name' => 'Surabaya'], ['type' => 'lokal', 'fee' => 10000]);
        DeliveryZone::firstOrCreate(['name' => 'Luar Kota'], ['type' => 'luar_kota', 'fee' => 30000]);
    }
}
