<?php

use App\Models\Supplier;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('components.layouts.app')] class extends Component {
    public Supplier $supplier;
    public string $name = '';
    public string $phone = '';

    public function mount(): void
    {
        $this->name = $this->supplier->name;
        $this->phone = $this->supplier->phone ?? '';
    }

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
        $this->supplier->update($this->all());
        session()->flash('success', 'Supplier updated successfully.');
        $this->redirect(route('suppliers.index'), navigate: true);
    }
}; ?>

<div class="flex flex-col gap-6">
    <div class="flex items-center gap-4">
        <flux:button href="{{ route('suppliers.index') }}" icon="arrow-left" wire:navigate variant="ghost"></flux:button>
        <h1 class="text-2xl font-semibold">Edit Supplier</h1>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6 max-w-lg">
        <flux:input wire:model="name" label="Supplier Name" required autofocus />
        <flux:input wire:model="phone" label="Phone Number" type="tel" />

        <div class="flex gap-2">
            <flux:button variant="primary" type="submit">Update</flux:button>
            <flux:button href="{{ route('suppliers.index') }}" wire:navigate variant="ghost">Cancel</flux:button>
        </div>
    </form>
</div>
