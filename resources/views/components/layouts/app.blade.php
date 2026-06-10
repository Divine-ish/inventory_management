<x-layouts.app.sidebar>
    <flux:main>
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 dark:border-green-800 dark:bg-green-900/50 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        {{ $slot }}
    </flux:main>
</x-layouts.app.sidebar>
