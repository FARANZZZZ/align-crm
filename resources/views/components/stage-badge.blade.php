@props(['stage'])

@php
    $colors = [
        'new' => 'bg-slate/10 text-slate',
        'proposal' => 'bg-primary/10 text-primary',
        'negotiation' => 'bg-amber/10 text-amber',
        'won' => 'bg-green-100 text-green-700',
        'lost' => 'bg-red-100 text-red-700',
    ];
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $colors[$stage] ?? 'bg-gray-100 text-gray-600' }}">
    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
    {{ ucfirst($stage) }}
</span>
