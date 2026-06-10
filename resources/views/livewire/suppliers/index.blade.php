<?php

use App\Models\Supplier;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public string $search = '';

    public function delete(Supplier $supplier): void
    {
        $supplier->delete();
        session()->flash('success', 'Supplier deleted successfully.');
    }

    public function with(): array
    {
        return [
            'suppliers' => Supplier::withCount('stockIns')
                ->when($this->search, fn ($q) => $q->where('name', 'like', '%' . $this->search . '%'))
                ->orderBy('name')
                ->paginate(15),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold">Suppliers</h1>
        <flux:button href="{{ route('suppliers.create') }}" icon="plus" wire:navigate>Add Supplier</flux:button>
    </div>

    <flux:input wire:model.live="search" placeholder="Search suppliers..." icon="magnifying-glass" class="max-w-sm" />

    <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-zinc-50 dark:bg-zinc-900">
                    <th class="px-4 py-3 text-left font-medium">Name</th>
                    <th class="px-4 py-3 text-left font-medium">Phone</th>
                    <th class="px-4 py-3 text-left font-medium">Deliveries</th>
                    <th class="px-4 py-3 text-left font-medium">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($suppliers as $supplier)
                    <tr class="border-t border-neutral-200 dark:border-neutral-700">
                        <td class="px-4 py-3">{{ $supplier->name }}</td>
                        <td class="px-4 py-3">{{ $supplier->phone ?? '—' }}</td>
                        <td class="px-4 py-3">{{ $supplier->stock_ins_count }}</td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2">
                                <flux:button href="{{ route('suppliers.edit', $supplier) }}" size="sm" icon="pencil" wire:navigate>Edit</flux:button>
                                <flux:button size="sm" icon="trash" variant="danger" wire:confirm="Delete this supplier?" wire:click="delete({{ $supplier->id }})">Delete</flux:button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-zinc-500">No suppliers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $suppliers->links() }}</div>
</div>
