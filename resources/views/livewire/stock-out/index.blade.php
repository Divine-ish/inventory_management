<?php

use App\Models\StockOut;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public function delete(StockOut $stockOut): void
    {
        $product = $stockOut->product;
        $product->increment('quantity', $stockOut->quantity);
        $stockOut->delete();
        session()->flash('success', 'Stock-out entry deleted and product quantity restored.');
    }

    public function with(): array
    {
        return [
            'stockOuts' => StockOut::with('product')->orderByDesc('date')->paginate(15),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Stock Out</h1>
        <flux:button href="{{ route('stock-out.create') }}" icon="plus" wire:navigate>Record Stock Out</flux:button>
    </div>

    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-zinc-50 dark:bg-zinc-900">
                    <th class="px-4 py-3 text-left font-medium">Date</th>
                    <th class="px-4 py-3 text-left font-medium">Product</th>
                    <th class="px-4 py-3 text-left font-medium">Quantity</th>
                    <th class="px-4 py-3 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stockOuts as $stockOut)
                    <tr class="border-t border-neutral-200 dark:border-neutral-700">
                        <td class="px-4 py-3">{{ $stockOut->date->format('M d, Y') }}</td>
                        <td class="px-4 py-3">{{ $stockOut->product->name }}</td>
                        <td class="px-4 py-3">{{ $stockOut->quantity }}</td>
                        <td class="px-4 py-3">
                            <flux:button size="sm" icon="trash" variant="danger" wire:confirm="Delete this stock-out entry? This will restore product quantity." wire:click="delete({{ $stockOut->id }})">Delete</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500">No stock-out records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $stockOuts->links() }}</div>
</div>
