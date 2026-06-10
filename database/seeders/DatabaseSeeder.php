<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $products = Product::insert([
            ['name' => 'Rice (25kg)', 'quantity' => 100, 'price' => 35000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sugar (1kg)', 'quantity' => 300, 'price' => 1800, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cooking Oil (5L)', 'quantity' => 80, 'price' => 12000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Beans (5kg)', 'quantity' => 150, 'price' => 7500, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maize Flour (10kg)', 'quantity' => 120, 'price' => 9000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Salt (1kg)', 'quantity' => 400, 'price' => 800, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Soap Bar', 'quantity' => 500, 'price' => 1000, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Milk Powder (500g)', 'quantity' => 90, 'price' => 5500, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Wheat Flour (2kg)', 'quantity' => 200, 'price' => 2500, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Bottled Water (1.5L)', 'quantity' => 1000, 'price' => 700, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Supplier::insert([
            ['name' => 'Divine Suppliers Ltd', 'phone' => '0788123456', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kigali Wholesale Ltd', 'phone' => '0788234567', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'RWANDA Food Traders', 'phone' => '0788345678', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nyarugenge Distributors', 'phone' => '0788456789', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'East Africa Supplies', 'phone' => '0788567890', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Premium Goods Ltd', 'phone' => '0788678901', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sunrise Traders', 'phone' => '0788789012', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Smart Supply Co.', 'phone' => '0788890123', 'created_at' => now(), 'updated_at' => now()],
        ]);

        $products = Product::all()->keyBy('name');
        $suppliers = Supplier::all()->keyBy('name');

        StockIn::insert([
            ['product_id' => $products['Rice (25kg)']->id, 'supplier_id' => $suppliers['Divine Suppliers Ltd']->id, 'quantity' => 50, 'date' => '2026-06-01', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Sugar (1kg)']->id, 'supplier_id' => $suppliers['Kigali Wholesale Ltd']->id, 'quantity' => 100, 'date' => '2026-06-02', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Cooking Oil (5L)']->id, 'supplier_id' => $suppliers['RWANDA Food Traders']->id, 'quantity' => 30, 'date' => '2026-06-03', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Beans (5kg)']->id, 'supplier_id' => $suppliers['Nyarugenge Distributors']->id, 'quantity' => 40, 'date' => '2026-06-04', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Salt (1kg)']->id, 'supplier_id' => $suppliers['East Africa Supplies']->id, 'quantity' => 100, 'date' => '2026-06-05', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Soap Bar']->id, 'supplier_id' => $suppliers['Premium Goods Ltd']->id, 'quantity' => 150, 'date' => '2026-06-06', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Wheat Flour (2kg)']->id, 'supplier_id' => $suppliers['Sunrise Traders']->id, 'quantity' => 80, 'date' => '2026-06-07', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Bottled Water (1.5L)']->id, 'supplier_id' => $suppliers['Smart Supply Co.']->id, 'quantity' => 300, 'date' => '2026-06-08', 'created_at' => now(), 'updated_at' => now()],
        ]);

        StockOut::insert([
            ['product_id' => $products['Rice (25kg)']->id, 'quantity' => 20, 'date' => '2026-06-09', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Sugar (1kg)']->id, 'quantity' => 50, 'date' => '2026-06-09', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Cooking Oil (5L)']->id, 'quantity' => 10, 'date' => '2026-06-10', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Beans (5kg)']->id, 'quantity' => 15, 'date' => '2026-06-10', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Salt (1kg)']->id, 'quantity' => 40, 'date' => '2026-06-11', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Soap Bar']->id, 'quantity' => 80, 'date' => '2026-06-11', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Wheat Flour (2kg)']->id, 'quantity' => 30, 'date' => '2026-06-12', 'created_at' => now(), 'updated_at' => now()],
            ['product_id' => $products['Bottled Water (1.5L)']->id, 'quantity' => 150, 'date' => '2026-06-12', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
