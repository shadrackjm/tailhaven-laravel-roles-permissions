@php
    use App\Models\{AdoptionApplication, Animal, CareLog, Donation};

    $available = Animal::where('status', 'available')->count();
    $waiting = AdoptionApplication::whereIn('status', ['new', 'reviewing'])->count();
    $careToday = CareLog::whereDate('logged_at', today())->count();
    $donated = Donation::where('received_on', '>=', now()->startOfMonth())->sum('amount');
    $arrivals = Animal::latest('intake_date')->take(4)->get();
    $care = CareLog::with('animal', 'author')->latest('logged_at')->take(4)->get();
@endphp

<x-layouts::app :title="__('Dashboard')">
    <flux:heading size="xl">Hello, {{ auth()->user()->name }}</flux:heading>
    <flux:text class="mt-1">Here is what is happening at Tailhaven today.</flux:text>

    <div class="mt-8 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        <flux:card>
            <flux:text>Ready for adoption</flux:text>
            <flux:heading size="xl" class="mt-2">{{ $available }}</flux:heading>
        </flux:card>

        @can('applications.view')
            <flux:card>
                <flux:text>Applications waiting</flux:text>
                <flux:heading size="xl" class="mt-2">{{ $waiting }}</flux:heading>
            </flux:card>
        @endcan

        <flux:card>
            <flux:text>Care logged today</flux:text>
            <flux:heading size="xl" class="mt-2">{{ $careToday }}</flux:heading>
        </flux:card>

        @can('donations.view')
            <flux:card>
                <flux:text>Donations this month</flux:text>
                <flux:heading size="xl" class="mt-2">${{ number_format($donated) }}</flux:heading>
            </flux:card>
        @endcan
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <section>
            <flux:heading size="lg">Newest arrivals</flux:heading>
            <div class="mt-3 space-y-2">
                @foreach ($arrivals as $animal)
                    <flux:card size="sm" class="flex items-center justify-between">
                        <flux:link :href="route('animals.show', $animal)" wire:navigate>{{ $animal->name }}</flux:link>
                        <x-status-badge :status="$animal->status" />
                    </flux:card>
                @endforeach
            </div>
        </section>

        <section>
            <flux:heading size="lg">Latest care</flux:heading>
            <div class="mt-3 space-y-2">
                @foreach ($care as $log)
                    <flux:card size="sm" class="flex items-center justify-between">
                        <flux:text>{{ $log->animal->name }}: {{ $log->activity }}</flux:text>
                        <flux:text size="sm">{{ $log->author->name }}, {{ $log->logged_at->diffForHumans() }}</flux:text>
                    </flux:card>
                @endforeach
            </div>
        </section>
    </div>
</x-layouts::app>
