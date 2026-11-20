<?php

use App\Models\Animal;
use App\Models\CareLog;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Authorize;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Care log')] class extends Component {
    public ?int $animal_id = null;
    public string $activity = 'walk';
    public string $note = '';

    #[Computed]
    public function logs()
    {
        return CareLog::with('animal', 'author')->latest('logged_at')->take(20)->get();
    }

    #[Authorize('care-logs.create')]
    public function log(): void
    {
        $data = $this->validate([
            'animal_id' => ['required', Rule::exists('animals', 'id')],
            'activity' => ['required', Rule::in(CareLog::ACTIVITIES)],
            'note' => ['nullable', 'string', 'max:200'],
        ]);

        CareLog::create($data + ['user_id' => auth()->id(), 'logged_at' => now()]);

        $this->reset('note');
        Flux::toast(variant: 'success', text: 'Logged. Thank you!');
    }

    #[Authorize('delete', 'log')]
    public function delete(CareLog $log): void
    {
        $log->delete();
    }
}; ?>

<div class="max-w-3xl">
    <flux:heading size="xl">Care log</flux:heading>
    <flux:text class="mt-1">Every walk, meal and cuddle, so the next person knows.</flux:text>

    @can('care-logs.create')
    <form wire:submit="log" class="mt-6 flex flex-wrap items-end gap-3">
        <flux:select wire:model="animal_id" label="Animal" placeholder="Choose an animal" class="max-w-48">
            @foreach (Animal::whereNot('status', 'adopted')->orderBy('name')->get() as $animal)
                <flux:select.option :value="$animal->id">{{ $animal->name }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model="activity" label="Activity" class="max-w-36">
            @foreach (CareLog::ACTIVITIES as $option)
                <flux:select.option :value="$option">{{ ucfirst($option) }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="note" label="Note" placeholder="Optional" class="max-w-64" />

        <flux:button type="submit" variant="primary">Log it</flux:button>
    </form>
    @endcan

    <div class="mt-8 space-y-3">
        @foreach ($this->logs as $log)
            <flux:card size="sm" wire:key="log-{{ $log->id }}" class="flex items-center justify-between gap-4">
                <div>
                    <flux:heading>{{ $log->animal->name }}: {{ $log->activity }}</flux:heading>
                    <flux:text size="sm">{{ $log->note }} · {{ $log->author->name }}, {{ $log->logged_at->diffForHumans() }}</flux:text>
                </div>

                @can('delete', $log)
                    <flux:button size="sm" variant="ghost" icon="trash" wire:click="delete({{ $log->id }})" />
                @endcan
            </flux:card>
        @endforeach
    </div>
</div>
