<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Customers</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between monterey-toolbar">
                <form method="get" action="{{ route('admin.customers.index') }}" class="flex w-full sm:w-auto gap-2">
                    <input class="monterey-input sm:w-72" type="text" name="q" value="{{ $q }}" placeholder="Search name/email/phone" />
                    <button class="monterey-btn-primary">Search</button>
                </form>
                <div class="flex gap-2">
                    <a href="{{ route('admin.customers.create') }}" class="monterey-btn-primary">Add Customer</a>
                    <a href="{{ route('admin.suppliers.index') }}" class="monterey-btn-secondary">Suppliers</a>
                </div>
            </div>

            <div class="overflow-hidden monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Phone</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($customers as $customer)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $customer->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $customer->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $customer->email ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $customer->phone ?? '-' }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.customers.edit', $customer) }}" class="monterey-btn-secondary">Edit</a>
                                    <form method="post" action="{{ route('admin.customers.destroy', $customer) }}" class="inline" onsubmit="return confirm('Delete this customer?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No customers found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>
