<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Stock Activities</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Increase</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format((float)$summaryIncrease,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Decrease</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format((float)$summaryDecrease,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Net Change</div>
                    <div class="text-2xl font-bold {{ $netChange>=0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format((float)$netChange,2) }}</div>
                </div>
            </div>

            <div class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3">
                <form method="get" action="{{ route('admin.stock.activities') }}" class="col-span-4 grid grid-cols-1 sm:grid-cols-6 gap-2">
                    <select name="product_id" class="monterey-input">
                        <option value="">All Products</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}" @selected($productId==$p->id)>{{ $p->name }}</option>
                        @endforeach
                    </select>
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <input class="monterey-input" type="text" name="user" value="{{ $user }}" placeholder="User ID" />
                    <div class="sm:col-span-2 flex gap-2">
                        <button class="monterey-btn-primary">Filter</button>
                        <a href="{{ route('admin.stock.activities') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Reset</a>
                    </div>
                </form>
            </div>

            <div class="monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Type</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Number</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Effect</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($items as $it)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ \Illuminate\Support\Carbon::parse($it['date'])->format('Y-m-d') }}</td>
                                <td class="px-4 py-3 text-sm">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $it['type']==='adjustment' ? 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-900/30 dark:text-amber-200' }}">{{ ucfirst($it['type']) }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-blue-600">{{ $it['number'] }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $it['description'] }}</td>
                                <td class="px-4 py-3 text-sm text-right {{ $it['positive'] ? 'text-green-600' : 'text-red-600' }}">{{ number_format((float)$it['total'],2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    @if($it['type']==='adjustment')
                                        <a href="{{ route('admin.stock-adjustments.show', $it['id']) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">View</a>
                                    @else
                                        <a href="{{ route('admin.stock-opname.show', $it['id']) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">View</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No activities found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
