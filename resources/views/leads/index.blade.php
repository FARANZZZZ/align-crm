<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">Leads</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        <a href="{{ route('leads.create') }}"
           class="bg-primary text-white px-4 py-2 rounded-lg inline-block mb-4 text-sm font-medium">
            + New Lead
        </a>

        <!-- Desktop table -->
        <div class="hidden md:block bg-white rounded-xl border border-gray-200 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Company</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leads as $lead)
                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                            <td class="p-3"><a href="{{ route('leads.show', $lead) }}" class="text-primary font-medium">{{ $lead->name }}</a></td>
                            <td class="p-3">{{ $lead->company ?? '—' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-slate">{{ ucfirst($lead->status) }}</span>
                            </td>
                            <td class="p-3 space-x-2">
                                <a href="{{ route('leads.edit', $lead) }}" class="text-sm text-slate">Edit</a>
                                @if($lead->status !== 'converted')
                                    <form action="{{ route('leads.convert', $lead) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="text-sm text-green-600">Convert</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-4 text-center text-slate">No leads yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="md:hidden space-y-3">
            @forelse ($leads as $lead)
                <div class="bg-white rounded-xl border border-gray-200 p-4">
                    <div class="flex justify-between items-start mb-2">
                        <a href="{{ route('leads.show', $lead) }}" class="font-medium text-primary">{{ $lead->name }}</a>
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-slate shrink-0">{{ ucfirst($lead->status) }}</span>
                    </div>
                    <p class="text-sm text-slate mb-3">{{ $lead->company ?? '—' }}</p>
                    <div class="flex gap-4 text-sm border-t border-gray-100 pt-3">
                        <a href="{{ route('leads.edit', $lead) }}" class="text-slate">Edit</a>
                        @if($lead->status !== 'converted')
                            <form action="{{ route('leads.convert', $lead) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-green-600">Convert</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p class="text-center text-slate py-6">No leads yet.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $leads->links() }}</div>
    </div>
</x-app-layout>
