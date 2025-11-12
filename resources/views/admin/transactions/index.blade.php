<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Cash Transactions</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
                <form method="get" action="{{ route('admin.transactions.index') }}" class="col-span-3 grid grid-cols-1 sm:grid-cols-7 gap-2">
                    <input class="col-span-2 monterey-input" type="text" name="q" value="{{ $q }}" placeholder="Keyword" />
                    <select name="cash_id" class="monterey-input">
                        <option value="">All Cash</option>
                        @foreach($cashes as $c)
                            <option value="{{ $c->id }}" @selected($cashId==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <select name="transaction_category_id" class="monterey-input">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected($categoryId==$cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <select name="type" class="monterey-input">
                        <option value="">Type</option>
                        <option value="in" @selected($type==='in')>Cash In</option>
                        <option value="out" @selected($type==='out')>Cash Out</option>
                    </select>
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <button class="col-span-1 monterey-btn-primary">Filter</button>
                </form>
                <div class="col-span-1 flex md:justify-end gap-2">
                    <a href="{{ route('admin.transactions.create') }}" class="monterey-btn-primary w-full md:w-auto justify-center">Add Transaction</a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Total Inflow</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format((float)$inflow,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Total Outflow</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format((float)$outflow,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Current Balance</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format((float)$balance,2) }}</div>
                </div>
            </div>

            <div class="monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Cash</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Amount</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($transactions as $t)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $t->date?->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $t->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $t->category?->parent_type==='out' ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-200' : 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' }}">{{ $t->category?->name ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $t->cash?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-right {{ $t->category?->parent_type==='out' ? 'text-red-600' : 'text-green-600' }}">{{ number_format((float)$t->amount,2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.transactions.edit', $t) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">Edit</a>
                                    <form method="post" action="{{ route('admin.transactions.destroy', $t) }}" class="inline" onsubmit="return confirm('Delete this transaction?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No transactions found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $transactions->links() }}</div>
        </div>
    </div>
</x-app-layout>
