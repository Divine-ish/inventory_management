<?php

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public string $startDate = '';
    public string $endDate = '';

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function with(): array
    {
        $query = Product::query();

        $stockInQuery = StockIn::with('product', 'supplier');
        $stockOutQuery = StockOut::with('product');

        if ($this->startDate && $this->endDate) {
            $stockInQuery->whereBetween('date', [$this->startDate, $this->endDate]);
            $stockOutQuery->whereBetween('date', [$this->startDate, $this->endDate]);
        }

        return [
            'totalProducts' => Product::count(),
            'totalStockValue' => Product::sum(\Illuminate\Support\Facades\DB::raw('quantity * price')),
            'lowStockProducts' => Product::where('quantity', '<', 10)->count(),
            'totalStockIn' => $stockInQuery->sum('quantity'),
            'totalStockOut' => $stockOutQuery->sum('quantity'),
            'products' => Product::withCount(['stockIns', 'stockOuts'])->orderBy('stock_outs_count', 'desc')->get(),
            'stockIns' => $stockInQuery->orderByDesc('date')->limit(10)->get(),
            'stockOuts' => $stockOutQuery->orderByDesc('date')->limit(10)->get(),
        ];
    }
}; ?>

<div class="flex flex-col gap-6">
    <h1 class="text-2xl font-semibold">Inventory Reports</h1>

    <div class="flex gap-4 items-center">
        <flux:input wire:model="startDate" label="From" type="date" />
        <flux:input wire:model="endDate" label="To" type="date" />
        <flux:button wire:click="$refresh" icon="arrow-path">Refresh</flux:button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <p class="text-sm text-zinc-500">Total Products</p>
            <p class="text-2xl font-bold">{{ $totalProducts }}</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <p class="text-sm text-zinc-500">Stock Value</p>
            <p class="text-2xl font-bold">{{ number_format($totalStockValue, 0, ',', ' ') }} RWF</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <p class="text-sm text-zinc-500">Low Stock Items</p>
            <p class="text-2xl font-bold {{ $lowStockProducts > 0 ? 'text-red-600' : '' }}">{{ $lowStockProducts }}</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <p class="text-sm text-zinc-500">Total Stock In</p>
            <p class="text-2xl font-bold text-green-600">{{ $totalStockIn }}</p>
        </div>
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
            <p class="text-sm text-zinc-500">Total Stock Out</p>
            <p class="text-2xl font-bold text-red-600">{{ $totalStockOut }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="px-4 py-3 border-b border-neutral-200 dark:border-neutral-700 font-medium">Fast-Moving Products</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-900">
                            <th class="px-4 py-2 text-left">Product</th>
                            <th class="px-4 py-2 text-left">Stock Out</th>
                            <th class="px-4 py-2 text-left">In Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products->take(10) as $product)
                            <tr class="border-t border-neutral-200 dark:border-neutral-700">
                                <td class="px-4 py-2">{{ $product->name }}</td>
                                <td class="px-4 py-2">{{ $product->stock_outs_count }}</td>
                                <td class="px-4 py-2">{{ $product->quantity }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-4 text-center text-zinc-500">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-xl border border-neutral-200 dark:border-neutral-700">
            <div class="px-4 py-3 border-b border-neutral-200 dark:border-neutral-700 font-medium">Recent Stock In</div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-zinc-50 dark:bg-zinc-900">
                            <th class="px-4 py-2 text-left">Date</th>
                            <th class="px-4 py-2 text-left">Product</th>
                            <th class="px-4 py-2 text-left">Qty</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockIns as $stockIn)
                            <tr class="border-t border-neutral-200 dark:border-neutral-700">
                                <td class="px-4 py-2">{{ $stockIn->date->format('M d') }}</td>
                                <td class="px-4 py-2">{{ $stockIn->product->name }}</td>
                                <td class="px-4 py-2">{{ $stockIn->quantity }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-4 py-4 text-center text-zinc-500">No data</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="rounded-xl border border-neutral-200 dark:border-neutral-700">
        <div class="px-4 py-3 border-b border-neutral-200 dark:border-neutral-700 font-medium">Recent Stock Out</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-zinc-50 dark:bg-zinc-900">
                        <th class="px-4 py-2 text-left">Date</th>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-left">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockOuts as $stockOut)
                        <tr class="border-t border-neutral-200 dark:border-neutral-700">
                            <td class="px-4 py-2">{{ $stockOut->date->format('M d') }}</td>
                            <td class="px-4 py-2">{{ $stockOut->product->name }}</td>
                            <td class="px-4 py-2">{{ $stockOut->quantity }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-4 text-center text-zinc-500">No data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
