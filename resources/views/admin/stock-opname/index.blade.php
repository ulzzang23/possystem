<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Stock Opname</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
                <form method="get" action="{{ route('admin.stock-opname.index') }}" class="col-span-3 grid grid-cols-1 sm:grid-cols-6 gap-2">
                    <input class="monterey-input" type="text" name="q" value="{{ $q }}" placeholder="Keyword or number" />
                    <select name="product_id" class="monterey-input">
                        <option value="">All Products</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" @selected($productId==$p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <input class="monterey-input" type="text" name="user" value="{{ $user }}" placeholder="User ID" />
                    <button class="monterey-btn-primary">Filter</button>
                </form>
                <div class="col-span-1 flex md:justify-end gap-2">
                    <a href="{{ route('admin.stock-opname.create') }}" class="monterey-btn-primary w-full md:w-auto justify-center">Add Opname</a>
                </div>
            </div>

            <div class="monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Number</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Net Diff</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($opnames as $o)
                            @php $sum = (float) $o->details->sum('difference'); @endphp
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $o->opname_date?->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 text-sm text-blue-600">{{ $o->opname_number }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $o->description }}</td>
                                <td class="px-4 py-3 text-sm text-right {{ $sum>=0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($sum,2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.stock-opname.show', $o) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">View</a>
                                    <a href="{{ route('admin.stock-opname.edit', $o) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">Edit</a>
                                    <form method="post" action="{{ route('admin.stock-opname.destroy', $o) }}" class="inline" onsubmit="return confirm('Delete this opname?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No opnames found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $opnames->links() }}</div>
        </div>
    </div>
</x-app-layout>
