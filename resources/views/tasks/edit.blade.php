<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Edit Task</h2>
    </x-slot>

    <div class="py-6 max-w-2xl mx-auto sm:px-6 lg:px-8">
        <form action="{{ route('tasks.update', $task) }}" method="POST" class="bg-white shadow rounded p-6 space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-sm font-medium mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $task->title) }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Description</label>
                <textarea name="description" class="w-full border rounded p-2" rows="3">{{ old('description', $task->description) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Due Date</label>
                <input type="datetime-local" name="due_date"
                       value="{{ old('due_date', $task->due_date?->format('Y-m-d\TH:i')) }}"
                       class="w-full border rounded p-2">
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Task</button>
                <a href="{{ route('tasks.index') }}" class="px-4 py-2 rounded border">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>
