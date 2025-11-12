<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Purchase Report</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="monterey-panel p-4">
                <form method="get" action="{{ route('admin.reports.purchases') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <select name="supplier_id" class="monterey-input">
                        <option value="">All Suppliers</option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" @selected($supplierId==$s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <div class="sm:col-span-2 flex gap-2">
                        <button class="monterey-btn-primary">Apply</button>
                        <a href="{{ route('admin.reports.export', ['type' => 'purchases-csv', 'from' => $from, 'to' => $to]) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Export CSV</a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Total Purchases</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format((float)$totalPurchases,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Purchase Count</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($purchaseCount) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Avg Purchase</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($purchaseCount ? $totalPurchases/$purchaseCount : 0,2) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 monterey-panel p-4">
                    <div class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Purchases Trend</div>
                    <canvas id="purchasesChart" height="110"></canvas>
                </div>
                <div class="monterey-panel p-4 overflow-auto">
                    <div class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Top Suppliers</div>
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-gray-500">
                                <th class="text-left py-1">Supplier</th>
                                <th class="text-right py-1">Count</th>
                                <th class="text-right py-1">Spend</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topSuppliers as $ts)
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="py-1 pr-2 text-gray-800 dark:text-gray-100">{{ $ts->supplier?->name ?? '-' }}</td>
                                    <td class="py-1 pl-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((int)$ts->cnt) }}</td>
                                    <td class="py-1 pl-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$ts->spend,2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = @json($dailyPurchases->pluck('d'));
        const data = @json($dailyPurchases->pluck('total'));
        const ctx = document.getElementById('purchasesChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Purchases',
                    data: data,
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.2)',
                    tension: 0.3,
                    fill: true,
                }]
            },
            options: {
                responsive: true,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    </script>
</x-app-layout>
