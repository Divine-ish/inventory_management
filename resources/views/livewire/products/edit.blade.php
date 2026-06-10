<?php

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public Product $product;
    public string $name = '';
    public int $quantity = 0;
    public float $price = 0;

    public function mount(): void
    {
        $this->name = $this->product->name;
        $this->quantity = $this->product->quantity;
        $this->price = $this->product->price;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ];
    }

    public function save(): void
    {
        $this->validate();
        $this->product->update($this->all());
        session()->flash('success', 'Product updated successfully.');
        $this->redirect(route('products.index'), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center gap-4">
        <flux:button href="{{ route('products.index') }}" icon="arrow-left" wire:navigate variant="ghost"></flux:button>
        <h1 class="text-2xl font-semibold">Edit Product</h1>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 max-w-lg">
        <flux:input wire:model="name" label="Product Name" required autofocus />
        <flux:input wire:model="quantity" label="Quantity" type="number" min="0" required />
        <flux:input wire:model="price" label="Price" type="number" step="0.01" min="0" required />

        <div class="flex gap-2">
            <flux:button variant="primary" type="submit">Update</flux:button>
            <flux:button href="{{ route('products.index') }}" wire:navigate variant="ghost">Cancel</flux:button>
        </div>
    </form>
</div>
