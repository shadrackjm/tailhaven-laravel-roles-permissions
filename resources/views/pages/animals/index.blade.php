<?php

use App\Models\Animal;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Authorize;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

new #[Title('Animals')] class extends Component {
    #[Url]
    public string $search = '';

    #[Url]
    public string $status = '';

    // The "New arrival" form
    public string $name = '';
    public string $species = 'dog';
    public string $breed = '';
    public string $sex = 'female';
    public int $age_months = 12;

    #[Computed]
    public function animals()
    {
        return Animal::query()
            ->when($this->search, fn ($query) => $query->where('name', 'like', "%{$this->search}%"))
            ->when($this->status, fn ($query) => $query->where('status', $this->status))
            ->orderBy('name')
            ->get();
    }

    #[Authorize('animals.create')]
    public function save(): void
    {
        $data = $this->validate([
            'name' => ['required', 'string', 'max:50'],
            'species' => ['required', Rule::in(Animal::SPECIES)],
            'breed' => ['nullable', 'string', 'max:50'],
            'sex' => ['required', Rule::in(['female', 'male'])],
            'age_months' => ['required', 'integer', 'min:0', 'max:300'],
        ]);

        Animal::create($data + ['status' => 'intake', 'intake_date' => today()]);

        $this->reset('name', 'breed');
        Flux::modal('add-animal')->close();
        Flux::toast(variant: 'success', text: "Welcome to Tailhaven, {$data['name']}!");
    }

    #[Authorize('animals.delete')]
    public function delete(Animal $animal): void
    {
        $animal->delete();

        Flux::toast(text: "{$animal->name} was removed.");
    }
}; ?>

<div>
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Animals</flux:heading>
            <flux:text class="mt-1">Every animal in our care right now.</flux:text>
        </div>

        @can('animals.create')
            <flux:modal.trigger name="add-animal">
                <flux:button variant="primary" icon="plus">Add animal</flux:button>
            </flux:modal.trigger>
        @endcan
    </div>

    <div class="mt-6 flex gap-3">
        <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" placeholder="Search by name" class="max-w-xs" />

        <flux:select wire:model.live="status" class="max-w-48">
            <flux:select.option value="">All statuses</flux:select.option>
            @foreach (Animal::STATUSES as $option)
                <flux:select.option :value="$option">{{ ucfirst($option) }}</flux:select.option>
            @endforeach
        </flux:select>
    </div>

    <flux:table class="mt-4">
        <flux:table.columns>
            <flux:table.column>Name</flux:table.column>
            <flux:table.column>Species</flux:table.column>
            <flux:table.column>Age</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->animals as $animal)
                <flux:table.row :key="$animal->id">
                    <flux:table.cell>
                        <flux:link :href="route('animals.show', $animal)" wire:navigate>{{ $animal->name }}</flux:link>
                        <flux:text size="sm">{{ $animal->breed }}</flux:text>
                    </flux:table.cell>
                    <flux:table.cell>{{ ucfirst($animal->species) }}</flux:table.cell>
                    <flux:table.cell>{{ $animal->age() }}</flux:table.cell>
                    <flux:table.cell><x-status-badge :status="$animal->status" /></flux:table.cell>
                    <flux:table.cell align="end">
                        @can('animals.delete')
                            <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $animal->id }})"
                                wire:confirm="Remove {{ $animal->name }} from Tailhaven?" />
                        @endcan
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="add-animal" class="md:w-96">
        <form wire:submit="save" class="space-y-5">
            <flux:heading size="lg">New arrival</flux:heading>

            <flux:input wire:model="name" label="Name" />

            <flux:select wire:model="species" label="Species">
                @foreach (Animal::SPECIES as $option)
                    <flux:select.option :value="$option">{{ ucfirst($option) }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="breed" label="Breed" />

            <flux:select wire:model="sex" label="Sex">
                <flux:select.option value="female">Female</flux:select.option>
                <flux:select.option value="male">Male</flux:select.option>
            </flux:select>

            <flux:input wire:model="age_months" type="number" label="Age in months" />

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">Add animal</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
