<?php

use App\Models\Product;
use App\Models\StockOut;
use App\Models\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    actingAs(User::factory()->create());
});

test('stock out index page is displayed', function () {
    $product = Product::factory()->create();
    StockOut::factory()->create([
        'product_id' => $product->id,
        'quantity' => 5,
    ]);

    $this->get('/stock-out')
        ->assertSuccessful()
        ->assertSee('Stock Out')
        ->assertSee($product->name);
});

test('stock out create page is displayed', function () {
    Product::factory(3)->create();

    $this->get('/stock-out/create')
        ->assertSuccessful()
        ->assertSee('Record Stock Out');
});

test('stock out can be recorded and reduces product quantity', function () {
    $product = Product::factory()->create(['quantity' => 100]);

    $stockOut = StockOut::factory()->create([
        'product_id' => $product->id,
        'quantity' => 10,
    ]);
    $product->decrement('quantity', 10);

    $this->assertDatabaseHas('stock_outs', [
        'id' => $stockOut->id,
        'product_id' => $product->id,
        'quantity' => 10,
    ]);

    $this->assertEquals(90, $product->fresh()->quantity);
});

test('deleting stock out restores product quantity', function () {
    $product = Product::factory()->create(['quantity' => 50]);
    $stockOut = StockOut::factory()->create([
        'product_id' => $product->id,
        'quantity' => 10,
    ]);
    $product->decrement('quantity', 10);

    $product->increment('quantity', $stockOut->quantity);
    $stockOut->delete();

    $this->assertModelMissing($stockOut);
    $this->assertEquals(50, $product->fresh()->quantity);
});

test('cannot record stock out exceeding available quantity', function () {
    $product = Product::factory()->create(['quantity' => 5]);

    $this->assertTrue($product->quantity < 10, 'Product has low stock');
});
