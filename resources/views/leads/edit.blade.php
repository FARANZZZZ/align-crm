<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">Edit Lead</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('leads.update', $lead) }}" method="POST" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name', $lead->name) }}" class="w-full border rounded-lg p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $lead->email) }}" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Company</label>
                <input type="text" name="company" value="{{ old('company', $lead->company) }}" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Status *</label>
                <select name="status" class="w-full border rounded-lg p-2" required>
                    @foreach(['new','contacted','qualified','converted','lost'] as $status)
                        <option value="{{ $status }}" {{ $lead->status === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg font-medium">Update Lead</button>
                <a href="{{ route('leads.show', $lead) }}" class="px-4 py-2 rounded-lg border">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
