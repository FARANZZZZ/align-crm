<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $deal->title }}</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-gray-500">Customer</p>
                <a href="{{ route('customers.show', $deal->customer) }}" class="font-medium text-blue-600">
                    {{ $deal->customer->name }}
                </a>
            </div>
            <div>
                <p class="text-sm text-gray-500">Value</p>
                <p class="font-medium">${{ number_format($deal->value, 2) }}</p>
            </div>
    <div>
        <p class="text-sm text-gray-500">Stage</p>
        <x-stage-badge :stage="$deal->stage" />
    </div>>
            <div>
                <p class="text-sm text-gray-500">Expected Close</p>
                <p class="font-medium">{{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}</p>
            </div>
            <div class="md:col-span-3">
                <a href="{{ route('deals.edit', $deal) }}" class="text-blue-600 text-sm">Edit Deal</a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-notes-panel :model="$deal" />
            <x-tasks-panel :model="$deal" />
        </div>
    </div>
</x-app-layout>
