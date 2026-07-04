@props(['model'])

<div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-2">Tasks</h3>

    <form action="{{ route('tasks.store') }}" method="POST" class="space-y-2 mb-4">
        @csrf
        <input type="hidden" name="taskable_type" value="{{ class_basename($model) }}">
        <input type="hidden" name="taskable_id" value="{{ $model->id }}">
        <input type="text" name="title" placeholder="New task..." class="w-full border rounded p-2" required>
        <input type="datetime-local" name="due_date" class="w-full border rounded p-2">
        <button class="bg-blue-600 text-white px-3 py-1 rounded text-sm">Add Task</button>
    </form>

   <ul class="space-y-2">
    @forelse ($model->tasks()->orderBy('due_date')->get() as $task)
    <li class="flex items-center justify-between border-b pb-2 text-sm gap-2">
        <div class="flex items-center gap-2 min-w-0">
            <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                @csrf @method('PATCH')
                <input type="checkbox" onchange="this.form.submit()" {{ $task->completed ? 'checked' : '' }}>
            </form>
            <span class="{{ $task->completed ? 'line-through text-gray-400' : '' }} truncate">{{ $task->title }}</span>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <span class="text-gray-400 text-xs">{{ $task->due_date?->format('M d, H:i') }}</span>
            <a href="{{ route('tasks.edit', $task) }}" class="text-primary text-xs">Edit</a>
            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 text-xs">Delete</button>
            </form>
        </div>
    </li>
    @empty
    <li class="text-gray-500 text-sm">No tasks yet.</li>
    @endforelse
</ul>
</div>
