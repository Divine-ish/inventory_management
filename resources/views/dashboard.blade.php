<x-layouts.app>
    @php
        $totalProducts = \App\Models\Product::count();
        $totalValue = \App\Models\Product::sum(\Illuminate\Support\Facades\DB::raw('quantity * price'));
        $lowStock = \App\Models\Product::where('quantity', '<', 10)->count();
        $recentStockIns = \App\Models\StockIn::with('product', 'supplier')->latest()->limit(5)->get();
        $recentStockOuts = \App\Models\StockOut::with('product')->latest()->limit(5)->get();
    @endphp

    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <h1 class="text-2xl font-semibold">Dashboard</h1>

        <div class="grid auto-rows-min gap-4 md:grid-cols-4">
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-zinc-500">Total Products</p>
                <p class="text-3xl font-bold">{{ $totalProducts }}</p>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-zinc-500">Stock Value</p>
                <p class="text-3xl font-bold">{{ number_format($totalValue, 0, ',', ' ') }} RWF</p>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-zinc-500">Low Stock Items</p>
                <p class="text-3xl font-bold {{ $lowStock > 0 ? 'text-red-600' : '' }}">{{ $lowStock }}</p>
            </div>
            <div class="relative overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700 p-4">
                <p class="text-sm text-zinc-500">Total Products</p>
                <p class="text-3xl font-bold">{{ $totalProducts }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700">
                <div class="px-4 py-3 border-b border-neutral-200 dark:border-neutral-700 font-medium">Recent Stock In</div>
                <div class="p-4">
                    @forelse ($recentStockIns as $stockIn)
                        <div class="flex justify-between py-1 text-sm">
                            <span>{{ $stockIn->product->name }} <span class="text-zinc-500">({{ $stockIn->supplier->name }})</span></span>
                            <span class="font-medium text-green-600">+{{ $stockIn->quantity }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">No recent stock-ins.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-neutral-200 dark:border-neutral-700">
                <div class="px-4 py-3 border-b border-neutral-200 dark:border-neutral-700 font-medium">Recent Stock Out</div>
                <div class="p-4">
                    @forelse ($recentStockOuts as $stockOut)
                        <div class="flex justify-between py-1 text-sm">
                            <span>{{ $stockOut->product->name }}</span>
                            <span class="font-medium text-red-600">-{{ $stockOut->quantity }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500">No recent stock-outs.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
