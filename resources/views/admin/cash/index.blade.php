<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Cash Drawers</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex items-center justify-between monterey-toolbar">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Total Balance</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format((float)$totalBalance,2) }}</div>
                </div>
                <a href="{{ route('admin.cash.create') }}" class="monterey-btn-primary">Add Cash</a>
            </div>

            <div class="overflow-hidden monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Balance</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($cashes as $cash)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $cash->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $cash->name }}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-900 dark:text-gray-100">{{ number_format((float)$cash->amount,2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.cash.edit', $cash) }}" class="monterey-btn-secondary">Edit</a>
                                    <form method="post" action="{{ route('admin.cash.destroy', $cash) }}" class="inline" onsubmit="return confirm('Delete this cash?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No cash drawers</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $cashes->links() }}</div>
        </div>
    </div>
</x-app-layout>
