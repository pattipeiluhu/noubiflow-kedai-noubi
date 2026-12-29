<?php

namespace Database\Factories;

use App\Models\CashFlow;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CashFlow>
 */
class CashFlowFactory extends Factory
{
    protected $model = CashFlow::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(['inflow', 'outflow']);
        $date = $this->faker->dateTimeBetween('-14 days', 'now')->format('Y-m-d');

        return [
            'purchase_id' => null,
            'reference_code' => strtoupper($type === 'inflow' ? 'IN-' : 'OUT-') . $this->faker->unique()->numerify('####'),
            'transaction_date' => $date,
            'type' => $type,
            'category' => $type === 'inflow' ? 'Penjualan Harian' : 'Operasional Kedai',
            'amount' => $type === 'inflow'
                ? $this->faker->numberBetween(250, 1500) * 1000
                : $this->faker->numberBetween(100, 750) * 1000,
            'notes' => 'Data dummy uji dashboard',
        ];
    }
}
