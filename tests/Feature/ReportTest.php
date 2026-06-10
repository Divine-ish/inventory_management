<?php

use App\Models\Product;
use App\Models\StockOut;
use App\Models\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    actingAs(User::factory()->create());
});

test('reports page is displayed', function () {
    $this->get('/reports')
        ->assertSuccessful()
        ->assertSee('Inventory Reports')
        ->assertSee('Total Products');
});

test('reports show correct product count', function () {
    Product::factory(5)->create();

    $this->get('/reports')
        ->assertSuccessful()
        ->assertSee('5');
});

test('reports show low stock count', function () {
    Product::factory()->create(['quantity' => 5]);

    $this->get('/reports')
        ->assertSuccessful()
        ->assertSee('1');
});

test('reports show total stock value', function () {
    Product::factory()->create(['quantity' => 10, 'price' => 50]);

    $this->get('/reports')
        ->assertSuccessful()
        ->assertSee('500 RWF');
});

test('reports shows fast moving products', function () {
    $product = Product::factory()->create();
    StockOut::factory(5)->create([
        'product_id' => $product->id,
    ]);

    $this->get('/reports')
        ->assertSuccessful()
        ->assertSee($product->name);
});
