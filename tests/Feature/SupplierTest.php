<?php

use App\Models\Supplier;
use App\Models\User;

use function Pest\Laravel\actingAs;

beforeEach(function () {
    actingAs(User::factory()->create());
});

test('suppliers index page is displayed', function () {
    Supplier::factory()->create(['name' => 'Test Supplier']);

    $this->get('/suppliers')
        ->assertSuccessful()
        ->assertSee('Test Supplier')
        ->assertSee('Suppliers');
});

test('supplier create page is displayed', function () {
    $this->get('/suppliers/create')
        ->assertSuccessful()
        ->assertSee('Add Supplier');
});

test('supplier can be created via model', function () {
    $supplier = Supplier::factory()->create([
        'name' => 'Acme Corp',
        'phone' => '+250788123456',
    ]);

    $this->assertDatabaseHas('suppliers', [
        'id' => $supplier->id,
        'name' => 'Acme Corp',
        'phone' => '+250788123456',
    ]);
});

test('supplier can be created without phone', function () {
    $supplier = Supplier::factory()->create([
        'name' => 'No Phone Co',
        'phone' => null,
    ]);

    $this->assertDatabaseHas('suppliers', [
        'name' => 'No Phone Co',
        'phone' => null,
    ]);
});

test('supplier edit page is displayed', function () {
    $supplier = Supplier::factory()->create();

    $this->get('/suppliers/'.$supplier->id.'/edit')
        ->assertSuccessful()
        ->assertSee('Edit Supplier')
        ->assertSee($supplier->name);
});

test('supplier can be updated via model', function () {
    $supplier = Supplier::factory()->create();

    $supplier->update([
        'name' => 'Updated Supplier',
        'phone' => '+250788999999',
    ]);

    $this->assertDatabaseHas('suppliers', [
        'id' => $supplier->id,
        'name' => 'Updated Supplier',
        'phone' => '+250788999999',
    ]);
});

test('supplier can be deleted via model', function () {
    $supplier = Supplier::factory()->create();
    $supplier->delete();

    $this->assertModelMissing($supplier);
});
