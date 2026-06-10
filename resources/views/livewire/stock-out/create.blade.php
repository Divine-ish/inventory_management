<?php

use App\Models\Product;
use App\Models\StockOut;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public int $product_id = 0;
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
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $product = Product::findOrFail($this->product_id);

        if ($product->quantity < $this->quantity) {
            $this->addError('quantity', 'Not enough stock available. Only ' . $product->quantity . ' in stock.');
            return;
        }

        $stockOut = StockOut::create($this->all());
        $product->decrement('quantity', $this->quantity);

        session()->flash('success', 'Stock out recorded and product quantity updated.');
        $this->redirect(route('stock-out.index'), navigate: true);
    }

    public function with(): array
    {
        return [
            'products' => Product::orderBy('name')->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center gap-4">
        <flux:button href="{{ route('stock-out.index') }}" icon="arrow-left" wire:navigate variant="ghost"></flux:button>
        <h1 class="text-2xl font-semibold">Record Stock Out</h1>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 max-w-lg">
        <flux:select wire:model="product_id" label="Product" required>
            @foreach ($products as $product)
                <flux:select.option value="{{ $product->id }}">{{ $product->name }} ({{ $product->quantity }} in stock)</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="quantity" label="Quantity" type="number" min="1" required />
        <flux:input wire:model="date" label="Date" type="date" required />

        <div class="flex gap-2">
            <flux:button variant="primary" type="submit">Save</flux:button>
            <flux:button href="{{ route('stock-out.index') }}" wire:navigate variant="ghost">Cancel</flux:button>
        </div>
    </form>
</div>
