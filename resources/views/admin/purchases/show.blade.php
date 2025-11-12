<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Purchase Detail</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">PO #</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $purchase->purchase_number }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Date</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $purchase->purchase_date?->format('Y-m-d H:i') }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Supplier</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $purchase->supplier?->name ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Payment</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ $purchase->type_payment ?? '-' }}</div>
                    </div>
                    <div>
                        <div class="text-sm text-gray-500 dark:text-gray-300">Status</div>
                        <div class="text-gray-900 dark:text-gray-100 font-medium">{{ ucfirst($purchase->status ?? 'unpaid') }}</div>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6">
                <div class="overflow-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 dark:bg-gray-900/30">
                            <tr>
                                <th class="px-3 py-2 text-left">Product</th>
                                <th class="px-3 py-2 text-right">Purchase Price</th>
                                <th class="px-3 py-2 text-right">Qty</th>
                                <th class="px-3 py-2 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($purchase->items as $it)
                                <tr>
                                    <td class="px-3 py-2 text-gray-900 dark:text-gray-100">{{ $it->product?->name ?? ('#'.$it->product_id) }}</td>
                                    <td class="px-3 py-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$it->purchase_price,2) }}</td>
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
                        <div class="text-gray-900 dark:text-gray-100">{{ $purchase->description ?? '-' }}</div>
                        @if($purchase->image)
                            <div class="mt-2">
                                <div class="text-sm text-gray-500 dark:text-gray-300">Attachment</div>
                                <a href="{{ $purchase->image }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline break-all">{{ $purchase->image }}</a>
                            </div>
                        @endif
                    </div>
                    <div class="space-y-1">
                        <div class="flex items-center justify-between font-semibold"><span class="text-gray-700 dark:text-gray-200">Total</span><span>{{ number_format((float)$purchase->total_cost,2) }}</span></div>
                    </div>
                </div>
                <div class="mt-4 flex gap-2">
                    <a href="{{ route('admin.purchases.edit', $purchase) }}" class="inline-flex items-center rounded-md bg-primary-600 px-4 py-2 text-white hover:bg-primary-700">Edit</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
