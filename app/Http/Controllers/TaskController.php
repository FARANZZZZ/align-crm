<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index(Request $request)
{
    $query = Task::where('user_id', auth()->id())->with('taskable')->orderBy('due_date');

    if ($request->filled('status')) {
        $query->where('completed', $request->status === 'done');
    }

    $tasks = $query->paginate(20);

    return view('tasks.index', compact('tasks'));
}

public function toggle(Task $task)
{
    $this->authorize('update', $task);
    $task->update(['completed' => !$task->completed]);
    return back();
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'due_date'      => 'nullable|date',
            'taskable_type' => 'required|string',
            'taskable_id'   => 'required|integer',
        ]);

        $modelClass = 'App\\Models\\' . $validated['taskable_type'];
        $taskable = $modelClass::findOrFail($validated['taskable_id']);

        if ($taskable->user_id !== auth()->id()) {
            abort(403);
        }

        $taskable->tasks()->create([
            'user_id'  => auth()->id(),
            'title'    => $validated['title'],
            'due_date' => $validated['due_date'] ?? null,
        ]);

        return back()->with('success', 'Task added.');
    }

    /**
     * Display the specified resource.
     */
    public function bulkUpdate(Request $request)
{
    $validated = $request->validate([
        'ids'    => 'required|array|min:1',
        'ids.*'  => 'integer',
        'action' => 'required|in:complete,incomplete',
    ]);

    $tasks = Task::whereIn('id', $validated['ids'])
        ->where('user_id', auth()->id())
        ->get();

    foreach ($tasks as $task) {
        $this->authorize('update', $task);
        $task->update(['completed' => $validated['action'] === 'complete']);
    }

    return back()->with('success', count($tasks) . ' task(s) updated.');
}

public function bulkDestroy(Request $request)
{
    $validated = $request->validate([
        'ids'   => 'required|array|min:1',
        'ids.*' => 'integer',
    ]);

    $tasks = Task::whereIn('id', $validated['ids'])
        ->where('user_id', auth()->id())
        ->get();

    foreach ($tasks as $task) {
        $this->authorize('delete', $task);
        $task->delete();
    }

    return back()->with('success', count($tasks) . ' task(s) deleted.');
}
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
public function edit(Task $task)
{
    $this->authorize('update', $task);
    return view('tasks.edit', compact('task'));
}

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Task $task)
{
    $this->authorize('update', $task);

    $validated = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'nullable|string',
        'due_date'    => 'nullable|date',
    ]);

    $task->update($validated);

    return redirect()->route('tasks.index')->with('success', 'Task updated.');
}
    /**
     * Remove the specified resource from storage.
     */
public function destroy(Task $task)
{
    $this->authorize('delete', $task);
    $task->delete();
    return back()->with('success', 'Task deleted.');
}
}
