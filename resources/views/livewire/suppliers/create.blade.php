<?php

use App\Models\Supplier;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public string $name = '';
    public string $phone = '';

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ];
    }

    public function save(): void
    {
        $this->validate();
        Supplier::create($this->all());
        session()->flash('success', 'Supplier created successfully.');
        $this->redirect(route('suppliers.index'), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center gap-4">
        <flux:button href="{{ route('suppliers.index') }}" icon="arrow-left" wire:navigate variant="ghost"></flux:button>
        <h1 class="text-2xl font-semibold">Add Supplier</h1>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 max-w-lg">
        <flux:input wire:model="name" label="Supplier Name" required autofocus />
        <flux:input wire:model="phone" label="Phone Number" type="tel" />

        <div class="flex gap-2">
            <flux:button variant="primary" type="submit">Save</flux:button>
            <flux:button href="{{ route('suppliers.index') }}" wire:navigate variant="ghost">Cancel</flux:button>
        </div>
    </form>
</div>
