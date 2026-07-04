<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">{{ $lead->name }}</h2>
    </x-slot>

    <div class="max-w-6xl mx-auto space-y-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg">{{ session('success') }}</div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 p-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <p class="text-sm text-slate">Email</p>
                <p class="font-medium">{{ $lead->email ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate">Phone</p>
                <p class="font-medium">{{ $lead->phone ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate">Company</p>
                <p class="font-medium">{{ $lead->company ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate">Source</p>
                <p class="font-medium">{{ $lead->source ?? '—' }}</p>
            </div>
            <div>
                <p class="text-sm text-slate">Status</p>
                <p class="font-medium">{{ ucfirst($lead->status) }}</p>
            </div>
            <div class="md:col-span-3 flex gap-3">
                <a href="{{ route('leads.edit', $lead) }}" class="text-primary text-sm font-medium">Edit Lead</a>
                @if($lead->status !== 'converted')
                    <form action="{{ route('leads.convert', $lead) }}" method="POST">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-green-600">Convert to Customer</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <x-notes-panel :model="$lead" />
            <x-tasks-panel :model="$lead" />
        </div>
    </div>
</x-app-layout>
