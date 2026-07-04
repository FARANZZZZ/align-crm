<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">Deals</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-4">
            <a href="{{ route('deals.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium text-center">
                + New Deal
            </a>

            <form method="GET">
                <select name="stage" onchange="this.form.submit()" class="border rounded-lg p-2 text-sm w-full sm:w-auto">
                    <option value="">All Stages</option>
                    @foreach(['new','proposal','negotiation','won','lost'] as $stage)
                        <option value="{{ $stage }}" {{ request('stage') === $stage ? 'selected' : '' }}>{{ ucfirst($stage) }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        <!-- Desktop table -->
        <div class="hidden md:block bg-white rounded-xl border border-gray-200 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="p-3">Title</th>
                        <th class="p-3">Customer</th>
                        <th class="p-3">Value</th>
                        <th class="p-3">Stage</th>
                        <th class="p-3">Close Date</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($deals as $deal)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-3"><a href="{{ route('deals.show', $deal) }}" class="text-primary font-medium">{{ $deal->title }}</a></td>
                        <td class="p-3">{{ $deal->customer->name }}</td>
                        <td class="p-3"><span class="font-mono">${{ number_format($deal->value, 0) }}</span></td>
                        <td class="p-3"><x-stage-badge :stage="$deal->stage" /></td>
                        <td class="p-3">{{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}</td>
                        <td class="p-3 space-x-2">
                            <a href="{{ route('deals.edit', $deal) }}" class="text-sm text-slate">Edit</a>
                            <form action="{{ route('deals.destroy', $deal) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this deal?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="p-4 text-center text-slate">No deals yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="md:hidden space-y-3">
            @forelse ($deals as $deal)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex justify-between items-start mb-2">
                    <a href="{{ route('deals.show', $deal) }}" class="font-medium text-primary">{{ $deal->title }}</a>
                    <x-stage-badge :stage="$deal->stage" />
                </div>
                <p class="text-sm text-slate">{{ $deal->customer->name }}</p>
                <p class="font-mono text-lg font-semibold mt-1">${{ number_format($deal->value, 0) }}</p>
                <p class="text-xs text-slate mt-1">Close: {{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}</p>
                <div class="flex gap-4 text-sm border-t border-gray-100 pt-3 mt-3">
                    <a href="{{ route('deals.edit', $deal) }}" class="text-slate">Edit</a>
                    <form action="{{ route('deals.destroy', $deal) }}" method="POST"
                          onsubmit="return confirm('Delete this deal?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-center text-slate py-6">No deals yet.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $deals->links() }}</div>
    </div>
</x-app-layout>
