@props(['status'])

@php
    $color = match ($status) {
        'available', 'approved' => 'green',
        'on-hold', 'reviewing' => 'amber',
        'fostered', 'new' => 'sky',
        'adopted' => 'violet',
        'rejected' => 'red',
        default => 'zinc',
    };
@endphp

<flux:badge size="sm" :color="$color">{{ ucfirst($status) }}</flux:badge>
