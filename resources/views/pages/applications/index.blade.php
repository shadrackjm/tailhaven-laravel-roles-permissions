<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Authorize;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Adoption applications')] class extends Component {
    // The "Record application" form, for people who apply by phone or in person
    public ?int $animal_id = null;
    public string $applicant_name = '';
    public string $email = '';
    public string $home_type = 'house with a yard';
    public bool $has_other_pets = false;

    #[Computed]
    public function applications()
    {
        return AdoptionApplication::with('animal', 'reviewer')->latest('id')->get();
    }

    #[Computed]
    public function adoptable()
    {
        return Animal::whereIn('status', ['available', 'on-hold'])->orderBy('name')->get();
    }

    #[Authorize('applications.create')]
    public function record(): void
    {
        $data = $this->validate([
            'animal_id' => ['required', Rule::exists('animals', 'id')],
            'applicant_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email'],
            'home_type' => ['required', 'string', 'max:50'],
            'has_other_pets' => ['boolean'],
        ]);

        AdoptionApplication::create($data);

        $this->reset('animal_id', 'applicant_name', 'email');
        Flux::modal('record-application')->close();
        Flux::toast(variant: 'success', text: 'Application recorded.');
    }

    #[Authorize('applications.review')]
    public function startReview(AdoptionApplication $application): void
    {
        $application->update(['status' => 'reviewing', 'reviewed_by' => auth()->id()]);
    }

    #[Authorize('applications.approve')]
    public function approve(AdoptionApplication $application): void
    {
        $application->update(['status' => 'approved', 'reviewed_by' => auth()->id()]);
        $application->animal->update(['status' => 'adopted']);

        Flux::toast(variant: 'success', text: "{$application->animal->name} is going home with {$application->applicant_name}!");
    }

    #[Authorize('applications.approve')]
    public function reject(AdoptionApplication $application): void
    {
        $application->update(['status' => 'rejected', 'reviewed_by' => auth()->id()]);
    }
}; ?>

<div>
    <div class="flex items-center justify-between">
        <div>
            <flux:heading size="xl">Adoption applications</flux:heading>
            <flux:text class="mt-1">People who want to give one of our animals a home.</flux:text>
        </div>

        @can('applications.create')
            <flux:modal.trigger name="record-application">
                <flux:button variant="primary" icon="plus">Record application</flux:button>
            </flux:modal.trigger>
        @endcan
    </div>

    <flux:table class="mt-6">
        <flux:table.columns>
            <flux:table.column>Applicant</flux:table.column>
            <flux:table.column>Animal</flux:table.column>
            <flux:table.column>Home</flux:table.column>
            <flux:table.column>Status</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->applications as $application)
                <flux:table.row :key="$application->id">
                    <flux:table.cell>
                        {{ $application->applicant_name }}
                        <flux:text size="sm">{{ $application->email }}</flux:text>
                    </flux:table.cell>
                    <flux:table.cell>{{ $application->animal->name }}</flux:table.cell>
                    <flux:table.cell>
                        {{ ucfirst($application->home_type) }}
                        <flux:text size="sm">{{ $application->has_other_pets ? 'Has other pets' : 'No other pets' }}</flux:text>
                    </flux:table.cell>
                    <flux:table.cell>
                        <x-status-badge :status="$application->status" />
                        @if ($application->reviewer)
                            <flux:text size="sm">by {{ $application->reviewer->name }}</flux:text>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell align="end">
                        @if ($application->status === 'new' && auth()->user()->can('applications.review'))
                            <flux:button size="sm" wire:click="startReview({{ $application->id }})">Start review</flux:button>
                        @elseif ($application->status === 'reviewing' && auth()->user()->can('applications.approve'))
                            <flux:button size="sm" variant="primary" wire:click="approve({{ $application->id }})">Approve</flux:button>
                            <flux:button size="sm" variant="danger" wire:click="reject({{ $application->id }})">Reject</flux:button>
                        @endif
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>

    <flux:modal name="record-application" class="md:w-96">
        <form wire:submit="record" class="space-y-5">
            <flux:heading size="lg">Record an application</flux:heading>

            <flux:select wire:model="animal_id" label="Animal" placeholder="Choose an animal">
                @foreach ($this->adoptable as $animal)
                    <flux:select.option :value="$animal->id">{{ $animal->name }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="applicant_name" label="Applicant name" />
            <flux:input wire:model="email" type="email" label="Email" />

            <flux:select wire:model="home_type" label="Home">
                <flux:select.option>house with a yard</flux:select.option>
                <flux:select.option>townhouse</flux:select.option>
                <flux:select.option>apartment</flux:select.option>
            </flux:select>

            <flux:checkbox wire:model="has_other_pets" label="Already has other pets" />

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">Save</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
