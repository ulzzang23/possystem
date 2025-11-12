<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Sales (POS)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 grid grid-cols-1 md:grid-cols-4 gap-3 monterey-toolbar">
                <form method="get" action="{{ route('admin.sales.index') }}" class="col-span-3 grid grid-cols-1 sm:grid-cols-5 gap-2">
                    <input class="col-span-2 monterey-input" type="text" name="q" value="{{ $q }}" placeholder="Order #" />
                    <select name="customer_id" class="col-span-2 monterey-input">
                        <option value="">All Customers</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" @selected($customerId==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <select name="type_payment" class="monterey-input">
                        <option value="">Payment Type</option>
                        <option value="cash" @selected($typePayment==='cash')>Cash</option>
                        <option value="transfer" @selected($typePayment==='transfer')>Transfer</option>
                        <option value="card" @selected($typePayment==='card')>Card</option>
                    </select>
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <button class="col-span-1 monterey-btn-primary">Filter</button>
                </form>
                <div class="col-span-1 flex md:justify-end">
                    <a href="{{ route('admin.sales.create') }}" class="monterey-btn-primary w-full md:w-auto justify-center">New Sale</a>
                </div>
            </div>

            <div class="overflow-hidden monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Order #</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Date</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Customer</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Payment</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Total</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($orders as $order)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $order->order_number }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $order->order_date?->format('Y-m-d H:i') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $order->customer?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $order->type_payment ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100 text-right">{{ number_format((float)$order->total_cost, 2) }}</td>
                                <td class="px-4 py-3 text-sm text-right">
                                    <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $order->status==='paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' }}">{{ ucfirst($order->status ?? 'unpaid') }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.sales.show', $order) }}" class="monterey-btn-secondary">View</a>
                                    <a href="{{ route('admin.sales.edit', $order) }}" class="monterey-btn-secondary">Edit</a>
                                    <a href="{{ route('admin.sales.receipt', $order) }}" target="_blank" class="monterey-btn-secondary">Receipt</a>
                                    <form method="post" action="{{ route('admin.sales.destroy', $order) }}" class="inline" onsubmit="return confirm('Delete this sale?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No sales found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $orders->links() }}</div>
        </div>
    </div>
</x-app-layout>
