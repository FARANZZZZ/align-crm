<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">New Lead</h2>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <form action="{{ route('leads.store') }}" method="POST" class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium mb-1">Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded-lg p-2" required>
                @error('name') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded-lg p-2">
                @error('email') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Company</label>
                <input type="text" name="company" value="{{ old('company') }}" class="w-full border rounded-lg p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Source</label>
                <input type="text" name="source" value="{{ old('source') }}" placeholder="e.g. Website, Referral" class="w-full border rounded-lg p-2">
            </div>

            <div class="flex gap-2 pt-2">
                <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg font-medium">Save Lead</button>
                <a href="{{ route('leads.index') }}" class="px-4 py-2 rounded-lg border">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
