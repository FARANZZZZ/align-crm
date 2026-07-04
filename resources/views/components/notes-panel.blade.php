@props(['model'])

<div class="bg-white p-4 rounded shadow">
    <h3 class="font-semibold mb-2">Notes</h3>

    <form action="{{ route('notes.store') }}" method="POST">
        @csrf
        <input type="hidden" name="notable_type" value="{{ class_basename($model) }}">
        <input type="hidden" name="notable_id" value="{{ $model->id }}">
        <textarea name="body" class="w-full border rounded p-2" rows="2" required></textarea>
        <button class="mt-2 bg-blue-600 text-white px-3 py-1 rounded">Add Note</button>
    </form>

    <ul class="mt-4 space-y-2">
        @foreach ($model->notes()->latest()->get() as $note)
        <li class="border-b pb-2 text-sm">
            {{ $note->body }}
            <span class="text-gray-400 block text-xs">{{ $note->created_at->diffForHumans() }}</span>
        </li>
        @endforeach
    </ul>
</div>
