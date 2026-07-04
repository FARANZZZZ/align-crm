<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Deal</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('deals.update', $deal) }}" method="POST" class="bg-white shadow rounded p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Customer *</label>
                <select name="customer_id" class="w-full border rounded p-2" required>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ $deal->customer_id == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Deal Title *</label>
                <input type="text" name="title" value="{{ old('title', $deal->title) }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Value ($)</label>
                <input type="number" step="0.01" name="value" value="{{ old('value', $deal->value) }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Stage *</label>
                <select name="stage" class="w-full border rounded p-2" required>
                    @foreach(['new','proposal','negotiation','won','lost'] as $stage)
                        <option value="{{ $stage }}" {{ $deal->stage === $stage ? 'selected' : '' }}>
                            {{ ucfirst($stage) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Expected Close Date</label>
                <input type="date" name="expected_close_date"
                       value="{{ old('expected_close_date', $deal->expected_close_date?->format('Y-m-d')) }}"
                       class="w-full border rounded p-2">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Deal</button>
                <a href="{{ route('deals.show', $deal) }}" class="px-4 py-2 rounded border">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
