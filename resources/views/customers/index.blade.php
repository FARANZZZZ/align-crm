<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink">Customers</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-lg mb-4">{{ session('success') }}</div>
        @endif

        <a href="{{ route('customers.create') }}"
           class="bg-primary text-white px-4 py-2 rounded-lg inline-block mb-4 text-sm font-medium">
            + New Customer
        </a>

        <!-- Desktop table -->
        <div class="hidden md:block bg-white rounded-xl border border-gray-200 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Company</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Deals</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="p-3"><a href="{{ route('customers.show', $customer) }}" class="text-primary font-medium">{{ $customer->name }}</a></td>
                        <td class="p-3">{{ $customer->company ?? '—' }}</td>
                        <td class="p-3">{{ $customer->email ?? '—' }}</td>
                        <td class="p-3"><span class="bg-gray-100 text-xs px-2 py-1 rounded-full text-slate">{{ $customer->deals_count }}</span></td>
                        <td class="p-3 space-x-2">
                            <a href="{{ route('customers.edit', $customer) }}" class="text-sm text-slate">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Delete this customer?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-sm text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-4 text-center text-slate">No customers yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile card list -->
        <div class="md:hidden space-y-3">
            @forelse ($customers as $customer)
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <div class="flex justify-between items-start mb-2">
                    <a href="{{ route('customers.show', $customer) }}" class="font-medium text-primary">{{ $customer->name }}</a>
                    <span class="bg-gray-100 text-xs px-2 py-1 rounded-full text-slate shrink-0">{{ $customer->deals_count }} deals</span>
                </div>
                <p class="text-sm text-slate">{{ $customer->company ?? '—' }}</p>
                <p class="text-sm text-slate mb-3">{{ $customer->email ?? '—' }}</p>
                <div class="flex gap-4 text-sm border-t border-gray-100 pt-3">
                    <a href="{{ route('customers.edit', $customer) }}" class="text-slate">Edit</a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST"
                          onsubmit="return confirm('Delete this customer?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600">Delete</button>
                    </form>
                </div>
            </div>
            @empty
            <p class="text-center text-slate py-6">No customers yet.</p>
            @endforelse
        </div>

        <div class="mt-4">{{ $customers->links() }}</div>
    </div>
</x-app-layout>
