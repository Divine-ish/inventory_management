<?php

use App\Models\StockIn;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public function delete(StockIn $stockIn): void
    {
        $product = $stockIn->product;
        $product->decrement('quantity', $stockIn->quantity);
        $stockIn->delete();
        session()->flash('success', 'Stock-in entry deleted and product quantity adjusted.');
    }

    public function with(): array
    {
        return [
            'stockIns' => StockIn::with('product', 'supplier')->orderByDesc('date')->paginate(15),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Stock In</h1>
        <flux:button href="{{ route('stock-in.create') }}" icon="plus" wire:navigate>Record Stock In</flux:button>
    </div>

    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-zinc-50 dark:bg-zinc-900">
                    <th class="px-4 py-3 text-left font-medium">Date</th>
                    <th class="px-4 py-3 text-left font-medium">Product</th>
                    <th class="px-4 py-3 text-left font-medium">Supplier</th>
                    <th class="px-4 py-3 text-left font-medium">Quantity</th>
                    <th class="px-4 py-3 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stockIns as $stockIn)
                    <tr class="border-t border-neutral-200 dark:border-neutral-700">
                        <td class="px-4 py-3">{{ $stockIn->date->format('M d, Y') }}</td>
                        <td class="px-4 py-3">{{ $stockIn->product->name }}</td>
                        <td class="px-4 py-3">{{ $stockIn->supplier->name }}</td>
                        <td class="px-4 py-3">{{ $stockIn->quantity }}</td>
                        <td class="px-4 py-3">
                            <flux:button size="sm" icon="trash" variant="danger" wire:confirm="Delete this stock entry? This will reduce product quantity." wire:click="delete({{ $stockIn->id }})">Delete</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-zinc-500">No stock-in records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $stockIns->links() }}</div>
</div>
