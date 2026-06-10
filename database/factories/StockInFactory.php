<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

class StockInFactory extends Factory
{
    protected $model = StockIn::class;

    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'supplier_id' => Supplier::factory(),
            'quantity' => fake()->numberBetween(10, 500),
            'date' => fake()->date(),
        ];
    }
}
