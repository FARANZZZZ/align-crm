<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">Dashboard</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <p class="text-xs font-medium text-slate uppercase tracking-wide">Leads</p>
            <p class="font-mono text-3xl font-semibold text-ink mt-2">{{ $stats['leads'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <p class="text-xs font-medium text-slate uppercase tracking-wide">Customers</p>
            <p class="font-mono text-3xl font-semibold text-ink mt-2">{{ $stats['customers'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <p class="text-xs font-medium text-slate uppercase tracking-wide">Open Deals</p>
            <p class="font-mono text-3xl font-semibold text-ink mt-2">{{ $stats['deals_open'] }}</p>
        </div>
        <div class="bg-amber/5 rounded-xl p-5 border-2 border-amber/30">
            <p class="text-xs font-medium text-amber uppercase tracking-wide">Pipeline Value</p>
            <p class="font-mono text-3xl font-semibold text-ink mt-2">${{ number_format($stats['deals_value'], 0) }}</p>
        </div>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <h3 class="font-display font-semibold mb-3 text-ink">Recent Deals</h3>
            @forelse ($recentDeals as $deal)
                <div class="flex justify-between items-center border-b border-gray-100 py-2.5 last:border-0">
                    <a href="{{ route('deals.show', $deal) }}" class="text-sm text-ink hover:text-primary">{{ $deal->title }}</a>
                    <span class="font-mono text-sm font-medium">${{ number_format($deal->value, 0) }}</span>
                </div>
            @empty
                <p class="text-sm text-slate">No deals yet.</p>
            @endforelse
        </div>
        <div class="bg-white rounded-xl p-5 border border-gray-200">
            <h3 class="font-display font-semibold mb-3 text-ink">Upcoming Tasks</h3>
            @forelse ($upcomingTasks as $task)
                <div class="flex justify-between items-center border-b border-gray-100 py-2.5 last:border-0">
                    <span class="text-sm text-ink">{{ $task->title }}</span>
                    <span class="text-xs font-mono text-slate">{{ $task->due_date?->format('M d') }}</span>
                </div>
            @empty
                <p class="text-sm text-slate">No upcoming tasks.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
