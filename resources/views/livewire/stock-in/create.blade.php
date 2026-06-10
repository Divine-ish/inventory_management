<?php

use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public int $product_id = 0;
    public int $supplier_id = 0;
    public int $quantity = 0;
    public string $date = '';

    public function mount(): void
    {
        $this->date = now()->format('Y-m-d');
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'required|exists:suppliers,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $stockIn = StockIn::create($this->all());

        $stockIn->product->increment('quantity', $stockIn->quantity);

        session()->flash('success', 'Stock in recorded and product quantity updated.');
        $this->redirect(route('stock-in.index'), navigate: true);
    }

    public function with(): array
    {
        return [
            'products' => Product::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center gap-4">
        <flux:button href="{{ route('stock-in.index') }}" icon="arrow-left" wire:navigate variant="ghost"></flux:button>
        <h1 class="text-2xl font-semibold">Record Stock In</h1>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 max-w-lg">
        <flux:select wire:model="product_id" label="Product" required>
            @foreach ($products as $product)
                <flux:select.option value="{{ $product->id }}">{{ $product->name }} ({{ $product->quantity }} in stock)</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model="supplier_id" label="Supplier" required>
            @foreach ($suppliers as $supplier)
                <flux:select.option value="{{ $supplier->id }}">{{ $supplier->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="quantity" label="Quantity" type="number" min="1" required />
        <flux:input wire:model="date" label="Date" type="date" required />

        <div class="flex gap-2">
            <flux:button variant="primary" type="submit">Save</flux:button>
            <flux:button href="{{ route('stock-in.index') }}" wire:navigate variant="ghost">Cancel</flux:button>
        </div>
    </form>
</div>
