<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $customer->name }}</h2>
    </x-slot>

    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow rounded p-6 grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium">{{ $customer->email ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="font-medium">{{ $customer->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Company</p>
                <p class="font-medium">{{ $customer->company ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Converted From Lead</p>
                <p class="font-medium">{{ $customer->lead->name ?? '—' }}</p>
            </div>
            <div class="md:col-span-2">
                <a href="{{ route('customers.edit', $customer) }}" class="text-blue-600 text-sm">Edit Customer</a>
            </div>
        </div>

        <!-- Deals -->
        <div class="bg-white shadow rounded p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-lg">Deals</h3>
                <a href="{{ route('deals.create', ['customer_id' => $customer->id]) }}"
                   class="bg-blue-600 text-white text-sm px-3 py-1 rounded">+ New Deal</a>
            </div>

            @forelse ($customer->deals as $deal)
                <div class="flex justify-between border-b py-2">
                    <a href="{{ route('deals.show', $deal) }}" class="text-blue-600">{{ $deal->title }}</a>
                    <span class="text-sm bg-gray-200 px-2 py-1 rounded">{{ ucfirst($deal->stage) }}</span>
                    <span class="font-medium">${{ number_format($deal->value, 2) }}</span>
                </div>
            @empty
                <p class="text-gray-500 text-sm">No deals yet.</p>
            @endforelse
        </div>


        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-notes-panel :model="$customer" />
            <x-tasks-panel :model="$customer" />
        </div>
    </div>
</x-app-layout>
