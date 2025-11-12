<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Sale Detail</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="monterey-panel p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Order #</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $sale->order_number }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Date</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $sale->order_date?->format('Y-m-d H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Customer</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $sale->customer?->name ?? 'Walk-in' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Payment</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $sale->type_payment ?? '-' }}</div>
                    </div>
                </div>
            </div>

            <div class="monterey-panel p-6">
                <div class="overflow-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-white/40 dark:bg-slate-900/20">
                            <tr>
                                <th class="px-3 py-2 text-left">Product</th>
                                <th class="px-3 py-2 text-right">Price</th>
                                <th class="px-3 py-2 text-right">Qty</th>
                                <th class="px-3 py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10 dark:divide-white/10">
                            @foreach($sale->items as $it)
                                <tr>
                                    <td class="px-3 py-2 text-gray-900 dark:text-gray-100">{{ $it->product?->name ?? ('#'.$it->product_id) }}</td>
                                    <td class="px-3 py-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$it->order_price,2) }}</td>
                                    <td class="px-3 py-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$it->quantity,2) }}</td>
                                    <td class="px-3 py-2 text-right text-gray-900 dark:text-gray-100">{{ number_format((float)$it->total_price,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <div class="text-sm text-gray-500 dark:text-gray-300">Note</div>
                        <div class="text-gray-900 dark:text-gray-100">{{ $sale->description ?? '-' }}</div>
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between"><span class="text-gray-600 dark:text-gray-300">Subtotal</span><span>{{ number_format((float)$sale->total_cost_before,2) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600 dark:text-gray-300">Percent Discount</span><span>{{ number_format((float)$sale->percent_discount,2) }}%</span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600 dark:text-gray-300">Amount Discount</span><span>{{ number_format((float)$sale->amount_discount,2) }}</span></div>
                        <div class="flex items-center justify-between font-semibold"><span class="text-gray-700 dark:text-gray-200">Total</span><span>{{ number_format((float)$sale->total_cost,2) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600 dark:text-gray-300">Paid</span><span>{{ number_format((float)$sale->input_payment,2) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600 dark:text-gray-300">Change</span><span>{{ number_format((float)$sale->return_payment,2) }}</span></div>
                        <div class="flex items-center justify-between"><span class="text-gray-600 dark:text-gray-300">Status</span>
                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs {{ $sale->status==='paid' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-200' }}">{{ ucfirst($sale->status ?? 'unpaid') }}</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.sales.receipt', $sale) }}" target="_blank" class="monterey-btn-secondary">Print Receipt</a>
                    <a href="{{ route('admin.sales.edit', $sale) }}" class="monterey-btn-primary">Edit</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
