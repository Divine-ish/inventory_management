<?php

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public string $search = '';

    public function delete(Product $product): void
    {
        $product->delete();
        session()->flash('success', 'Product deleted successfully.');
    }

    public function with(): array
    {
        return [
            'products' => Product::withSum('stockIns', 'quantity')->withSum('stockOuts', 'quantity')
                ->when($this->search, fn ($q) => $q->where('name', 'like', '%' . $this->search . '%'))
                ->orderBy('name')
                ->paginate(15),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Products</h1>
        <flux:button href="{{ route('products.create') }}" icon="plus" wire:navigate>Add Product</flux:button>
    </div>

    <flux:input wire:model.live="search" placeholder="Search products..." icon="magnifying-glass" class="max-w-sm" />

    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-zinc-50 dark:bg-zinc-900">
                    <th class="px-4 py-3 text-left font-medium">Name</th>
                    <th class="px-4 py-3 text-left font-medium">Quantity</th>
                    <th class="px-4 py-3 text-left font-medium">Price</th>
                    <th class="px-4 py-3 text-left font-medium">Total Value</th>
                    <th class="px-4 py-3 text-left font-medium">Stock In</th>
                    <th class="px-4 py-3 text-left font-medium">Stock Out</th>
                    <th class="px-4 py-3 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t border-neutral-200 dark:border-neutral-700">
                        <td class="px-4 py-3">{{ $product->name }}</td>
                        <td class="px-4 py-3">
                            <span class="{{ $product->quantity < 10 ? 'text-red-600 font-semibold' : '' }}">
                                {{ $product->quantity }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ number_format($product->price, 0, ',', ' ') }} RWF</td>
                        <td class="px-4 py-3">{{ number_format($product->quantity * $product->price, 0, ',', ' ') }} RWF</td>
                        <td class="px-4 py-3">{{ $product->stock_ins_sum_quantity ?? 0 }}</td>
                        <td class="px-4 py-3">{{ $product->stock_outs_sum_quantity ?? 0 }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <flux:button href="{{ route('products.edit', $product) }}" size="sm" icon="pencil" wire:navigate>Edit</flux:button>
                                <flux:button size="sm" icon="trash" variant="danger" wire:confirm="Delete this product?" wire:click="delete({{ $product->id }})">Delete</flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-zinc-500">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
</div>
