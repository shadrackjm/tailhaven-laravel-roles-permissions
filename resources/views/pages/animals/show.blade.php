<?php

use App\Models\Animal;
use App\Models\MedicalNote;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Authorize;
use Livewire\Component;

new class extends Component {
    public Animal $animal;

    public string $status = '';

    // The "Add medical note" form
    public string $type = 'check-up';
    public string $notes = '';

    public function mount(): void
    {
        $this->status = $this->animal->status;
    }

    #[Authorize('animals.change-status')]
    public function changeStatus(): void
    {
        $this->validate(['status' => ['required', Rule::in(Animal::STATUSES)]]);

        $this->animal->update(['status' => $this->status]);

        Flux::toast(variant: 'success', text: "{$this->animal->name} is now {$this->status}.");
    }

    #[Authorize('medical.create')]
    public function addNote(): void
    {
        $data = $this->validate([
            'type' => ['required', Rule::in(MedicalNote::TYPES)],
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $this->animal->medicalNotes()->create($data + ['user_id' => auth()->id(), 'noted_on' => today()]);

        $this->reset('notes');
        Flux::toast(variant: 'success', text: 'Medical note saved.');
    }
}; ?>

<div class="max-w-4xl">
    <flux:link :href="route('animals.index')" wire:navigate class="text-sm">&larr; All animals</flux:link>

    <div class="mt-4 flex items-start justify-between gap-6">
        <div>
            <flux:heading size="xl">{{ $animal->name }}</flux:heading>
            <flux:text class="mt-1">
                {{ ucfirst($animal->species) }} · {{ $animal->breed }} · {{ ucfirst($animal->sex) }} · {{ $animal->age() }}
                · with us since {{ $animal->intake_date->format('M j') }}
            </flux:text>
            <flux:text class="mt-3 max-w-xl">{{ $animal->story }}</flux:text>
        </div>

        @can('animals.change-status')
            <flux:select wire:model="status" wire:change="changeStatus" label="Status" class="w-44">
                @foreach (Animal::STATUSES as $option)
                    <flux:select.option :value="$option">{{ ucfirst($option) }}</flux:select.option>
                @endforeach
            </flux:select>
        @else
            <x-status-badge :status="$animal->status" />
        @endcan
    </div>

    <div class="mt-10 grid gap-8 lg:grid-cols-2">
        @can('medical.view')
        <section>
            <flux:heading size="lg">Medical notes</flux:heading>

            @can('medical.create')
            <form wire:submit="addNote" class="mt-4 space-y-3">
                <flux:select wire:model="type">
                    @foreach (MedicalNote::TYPES as $option)
                        <flux:select.option :value="$option">{{ ucfirst($option) }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:textarea wire:model="notes" rows="2" placeholder="What did you do or find?" />
                <flux:button type="submit" size="sm" variant="primary">Add note</flux:button>
            </form>
            @endcan

            <div class="mt-5 space-y-3">
                @foreach ($animal->medicalNotes as $note)
                    <flux:card size="sm" wire:key="note-{{ $note->id }}">
                        <div class="flex justify-between">
                            <flux:heading>{{ ucfirst($note->type) }}</flux:heading>
                            <flux:text size="sm">{{ $note->noted_on->format('M j') }} · {{ $note->author->name }}</flux:text>
                        </div>
                        <flux:text class="mt-1">{{ $note->notes }}</flux:text>
                    </flux:card>
                @endforeach
            </div>
        </section>
        @endcan

        <section>
            <flux:heading size="lg">Care log</flux:heading>

            <div class="mt-4 space-y-3">
                @foreach ($animal->careLogs as $log)
                    <flux:card size="sm" wire:key="log-{{ $log->id }}">
                        <div class="flex justify-between">
                            <flux:heading>{{ ucfirst($log->activity) }}</flux:heading>
                            <flux:text size="sm">{{ $log->logged_at->diffForHumans() }} · {{ $log->author->name }}</flux:text>
                        </div>
                        <flux:text class="mt-1">{{ $log->note }}</flux:text>
                    </flux:card>
                @endforeach
            </div>
        </section>
    </div>
</div>
