<?php

use App\Models\Donation;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Authorize;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Donations')] class extends Component {
    public string $donor_name = '';
    public string $email = '';
    public string $amount = '';
    public string $method = 'card';

    #[Computed]
    public function donations()
    {
        return Donation::latest('received_on')->get();
    }

    #[Authorize('donations.create')]
    public function save(): void
    {
        $data = $this->validate([
            'donor_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email'],
            'amount' => ['required', 'numeric', 'min:1'],
            'method' => ['required', Rule::in(Donation::METHODS)],
        ]);

        Donation::create($data + ['received_on' => today()]);

        $this->reset('donor_name', 'email', 'amount');
        Flux::modal('add-donation')->close();
        Flux::toast(variant: 'success', text: 'Donation recorded.');
    }
}; ?>

<div class="max-w-4xl">
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Donations</flux:heading>
            <flux:text class="mt-1">${{ number_format($this->donations->sum('amount')) }} from {{ $this->donations->count() }} kind people and businesses.</flux:text>
        </div>

        <div class="flex gap-2">
            @can('donations.export')
                <flux:button :href="route('donations.export')" icon="arrow-down-tray">Export CSV</flux:button>
            @endcan

            @can('donations.create')
                <flux:modal.trigger name="add-donation">
                    <flux:button variant="primary" icon="plus">Add donation</flux:button>
                </flux:modal.trigger>
            @endcan
        </div>
    </div>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>Donor</flux:table.column>
            <flux:table.column>Method</flux:table.column>
            <flux:table.column>Received</flux:table.column>
            <flux:table.column align="end">Amount</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->donations as $donation)
                <flux:table.row :key="$donation->id">
                    <flux:table.cell>
                        {{ $donation->donor_name }}
                        <flux:text size="sm">{{ $donation->email }}</flux:text>
                    </flux:table.cell>
                    <flux:table.cell>{{ ucfirst($donation->method) }}</flux:table.cell>
                    <flux:table.cell>{{ $donation->received_on->format('M j, Y') }}</flux:table.cell>
                    <flux:table.cell align="end">${{ number_format($donation->amount, 2) }}</flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="add-donation" class="md:w-96">
        <form wire:submit="save" class="space-y-5">
            <flux:heading size="lg">Add a donation</flux:heading>

            <flux:input wire:model="donor_name" label="Donor" />
            <flux:input wire:model="email" type="email" label="Email" />
            <flux:input wire:model="amount" type="number" label="Amount ($)" />

            <flux:select wire:model="method" label="Method">
                @foreach (Donation::METHODS as $option)
                    <flux:select.option :value="$option">{{ ucfirst($option) }}</flux:select.option>
                @endforeach
            </flux:select>

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">Save</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
