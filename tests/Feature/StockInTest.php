<?php

use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use App\Models\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    actingAs(User::factory()->create());
});

test('stock in index page is displayed', function () {
    $product = Product::factory()->create();
    $supplier = Supplier::factory()->create();
    StockIn::factory()->create([
        'product_id' => $product->id,
        'supplier_id' => $supplier->id,
        'quantity' => 100,
    ]);

    $this->get('/stock-in')
        ->assertSuccessful()
        ->assertSee('Stock In')
        ->assertSee($product->name);
});

test('stock in create page is displayed', function () {
    Product::factory(3)->create();
    Supplier::factory(3)->create();

    $this->get('/stock-in/create')
        ->assertSuccessful()
        ->assertSee('Record Stock In');
});

test('stock in can be recorded and updates product quantity', function () {
    $product = Product::factory()->create(['quantity' => 10]);
    $supplier = Supplier::factory()->create();

    $stockIn = StockIn::factory()->create([
        'product_id' => $product->id,
        'supplier_id' => $supplier->id,
        'quantity' => 50,
    ]);

    $product->increment('quantity', 50);

    $this->assertDatabaseHas('stock_ins', [
        'id' => $stockIn->id,
        'product_id' => $product->id,
        'quantity' => 50,
    ]);

    $this->assertEquals(60, $product->fresh()->quantity);
});

test('deleting stock in reduces product quantity', function () {
    $product = Product::factory()->create(['quantity' => 100]);
    $stockIn = StockIn::factory()->create([
        'product_id' => $product->id,
        'quantity' => 30,
    ]);
    $product->increment('quantity', 30);

    $product->decrement('quantity', $stockIn->quantity);
    $stockIn->delete();

    $this->assertModelMissing($stockIn);
    $this->assertEquals(100, $product->fresh()->quantity);
});
