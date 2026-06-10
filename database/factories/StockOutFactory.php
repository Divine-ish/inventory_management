<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockOutFactory extends Factory
{
    protected $model = StockOut::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'quantity' => fake()->numberBetween(1, 50),
            'date' => fake()->date(),
        ];
    }
}
