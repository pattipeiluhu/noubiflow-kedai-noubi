<?php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => 'Pempek '.fake()->unique()->word(),
            'category' => fake()->randomElement(['pempek', 'tekwan', 'frozen']),
            'price' => fake()->numberBetween(10, 80) * 1000,
            'is_active' => true,
        ];
    }
}
