<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">Tasks</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">
            <form method="GET">
                <select name="status" onchange="this.form.submit()" class="border rounded-lg p-2 text-sm w-full sm:w-auto">
                    <option value="">All Tasks</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="done" {{ request('status') === 'done' ? 'selected' : '' }}>Completed</option>
                </select>
            </form>

            <div id="bulk-bar" class="hidden flex-wrap items-center gap-2 bg-white border border-gray-200 rounded-lg px-3 py-2 shadow-sm">
                <span id="bulk-count" class="text-sm text-slate font-medium mr-1">0 selected</span>
                <button type="button" onclick="submitBulk('{{ route('tasks.bulkUpdate') }}', 'PATCH', 'complete')"
                        class="text-sm text-green-700 bg-green-50 hover:bg-green-100 px-3 py-1.5 rounded-lg font-medium">
                    Mark Complete
                </button>
                <button type="button" onclick="submitBulk('{{ route('tasks.bulkUpdate') }}', 'PATCH', 'incomplete')"
                        class="text-sm text-slate bg-gray-50 hover:bg-gray-100 px-3 py-1.5 rounded-lg font-medium">
                    Mark Incomplete
                </button>
                <button type="button" onclick="submitBulk('{{ route('tasks.bulkDestroy') }}', 'DELETE', '')"
                        class="text-sm text-red-700 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium">
                    Delete Selected
                </button>
            </div>
        </div>

        <form id="bulk-form" method="POST">
            @csrf
            <input type="hidden" name="_method" id="bulk-method" value="PATCH">
            <input type="hidden" name="action" id="bulk-action" value="">
            <div id="bulk-ids-container"></div>
        </form>

        <!-- Desktop table -->
        <div class="hidden md:block bg-white rounded-xl border border-gray-200 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="p-3 w-10"><input type="checkbox" id="select-all" onclick="toggleAll(this)"></th>
                        <th class="p-3">Title</th>
                        <th class="p-3">Related To</th>
                        <th class="p-3">Due</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $task)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-3"><input type="checkbox" class="task-select" value="{{ $task->id }}" onchange="updateBulkBar()"></td>
                        <td class="p-3 {{ $task->completed ? 'line-through text-gray-400' : '' }}">
                            @if($task->completed)<span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-2"></span>@endif
                            {{ $task->title }}
                        </td>
                        <td class="p-3 text-sm text-slate">
                            @if($task->taskable){{ class_basename($task->taskable) }}: {{ $task->taskable->name ?? $task->taskable->title }}@else—@endif
                        </td>
                        <td class="p-3 text-sm font-mono">{{ $task->due_date?->format('M d, Y H:i') ?? '—' }}</td>
                        <td class="p-3 space-x-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-sm text-primary">Edit</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="inline" onsubmit="return confirm('Delete this task?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-4 text-center text-slate">No tasks yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="md:hidden space-y-3">
            @forelse ($tasks as $task)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex items-start gap-3">
                    <input type="checkbox" class="task-select mt-1" value="{{ $task->id }}" onchange="updateBulkBar()">
                    <div class="flex-1 min-w-0">
                        <p class="{{ $task->completed ? 'line-through text-gray-400' : '' }} font-medium">
                            @if($task->completed)<span class="inline-block w-2 h-2 rounded-full bg-green-500 mr-2"></span>@endif
                            {{ $task->title }}
                        </p>
                        <p class="text-xs text-slate mt-1">
                            @if($task->taskable){{ class_basename($task->taskable) }}: {{ $task->taskable->name ?? $task->taskable->title }}@else—@endif
                        </p>
                        <p class="text-xs font-mono text-slate mt-1">{{ $task->due_date?->format('M d, Y H:i') ?? '—' }}</p>
                        <div class="flex gap-4 text-sm border-t border-gray-100 pt-2 mt-2">
                            <a href="{{ route('tasks.edit', $task) }}" class="text-primary">Edit</a>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600">Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <p class="text-center text-slate py-6">No tasks yet.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $tasks->links() }}</div>
    </div>

    @push('scripts')
    <script>
        function toggleAll(source) {
            document.querySelectorAll('.task-select').forEach(cb => cb.checked = source.checked);
            updateBulkBar();
        }
        function updateBulkBar() {
            const checked = document.querySelectorAll('.task-select:checked');
            const bar = document.getElementById('bulk-bar');
            const count = document.getElementById('bulk-count');
            if (checked.length > 0) {
                bar.classList.remove('hidden');
                bar.classList.add('flex');
                count.textContent = `${checked.length} selected`;
            } else {
                bar.classList.add('hidden');
                bar.classList.remove('flex');
            }
        }
        function submitBulk(url, method, action) {
            const checked = document.querySelectorAll('.task-select:checked');
            if (checked.length === 0) { alert('Select at least one task first.'); return; }
            if (method === 'DELETE' && !confirm(`Delete ${checked.length} selected task(s)? This cannot be undone.`)) return;
            const form = document.getElementById('bulk-form');
            form.action = url;
            document.getElementById('bulk-method').value = method;
            document.getElementById('bulk-action').value = action;
            const container = document.getElementById('bulk-ids-container');
            container.innerHTML = '';
            checked.forEach(cb => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = cb.value;
                container.appendChild(input);
            });
            form.submit();
        }
    </script>
    @endpush
</x-app-layout>
