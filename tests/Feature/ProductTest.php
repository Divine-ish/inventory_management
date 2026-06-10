<?php

use App\Models\Product;
use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\get;

beforeEach(function () {
    actingAs(User::factory()->create());
});

test('products index page is displayed', function () {
    Product::factory()->create(['name' => 'Test Product']);

    get('/products')
        ->assertSuccessful()
        ->assertSee('Test Product')
        ->assertSee('Products');
});

test('products index page is paginated', function () {
    Product::factory(20)->create();

    get('/products')
        ->assertSuccessful()
        ->assertSee('Showing');
});

test('products create page is displayed', function () {
    get('/products/create')
        ->assertSuccessful()
        ->assertSee('Add Product');
});

test('product can be created via model', function () {
    $product = Product::factory()->create([
        'name' => 'New Product',
        'quantity' => 50,
        'price' => 25.99,
    ]);

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'New Product',
        'quantity' => 50,
        'price' => 25.99,
    ]);
});

test('product edit page is displayed', function () {
    $product = Product::factory()->create();

    get('/products/'.$product->id.'/edit')
        ->assertSuccessful()
        ->assertSee('Edit Product')
        ->assertSee($product->name);
});

test('product can be updated via model', function () {
    $product = Product::factory()->create();

    $product->update([
        'name' => 'Updated Name',
        'quantity' => 100,
        'price' => 49.99,
    ]);

    $this->assertDatabaseHas('products', [
        'id' => $product->id,
        'name' => 'Updated Name',
        'quantity' => 100,
        'price' => 49.99,
    ]);
});

test('product can be deleted via model', function () {
    $product = Product::factory()->create();
    $product->delete();

    $this->assertModelMissing($product);
});

test('guest cannot access products page', function () {
    auth()->logout();

    get('/products')->assertRedirect('/login');
});

test('low stock products are flagged', function () {
    Product::factory()->create(['name' => 'LowItem', 'quantity' => 3]);

    get('/products')
        ->assertSuccessful()
        ->assertSee('LowItem')
        ->assertSee('text-red-600');
});
