<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Sales Report</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="monterey-panel p-4">
                <form method="get" action="{{ route('admin.reports.sales') }}" class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <select name="customer_id" class="monterey-input">
                        <option value="">All Customers</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" @selected($customerId==$c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <div class="sm:col-span-2 flex gap-2">
                        <button class="monterey-btn-primary">Apply</button>
                        <a href="{{ route('admin.reports.export', ['type' => 'sales-csv', 'from' => $from, 'to' => $to]) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Export CSV</a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Total Sales</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format((float)$totalSales,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Orders</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($orderCount) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Avg Order Value</div>
                    <div class="text-2xl font-bold text-gray-900 dark:text-gray-100">{{ number_format($orderCount ? $totalSales/$orderCount : 0,2) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 monterey-panel p-4">
                    <div class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Sales Trend</div>
                    <canvas id="salesChart" height="110"></canvas>
                </div>
                <div class="monterey-panel p-4 overflow-auto">
                    <div class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Best Selling Products</div>
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-gray-500">
                                <th class="text-left py-1">Product</th>
                                <th class="text-right py-1">Qty</th>
                                <th class="text-right py-1">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bestProducts as $bp)
                                <tr class="border-t border-gray-200 dark:border-gray-700">
                                    <td class="py-1 pr-2 text-gray-800 dark:text-gray-100">{{ $bp->product?->name ?? '-' }}</td>
                                    <td class="py-1 pl-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$bp->qty,2) }}</td>
                                    <td class="py-1 pl-2 text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$bp->revenue,2) }}</td>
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
        const labels = @json($dailySales->pluck('d'));
        const data = @json($dailySales->pluck('total'));
        const ctx = document.getElementById('salesChart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Sales',
                    data: data,
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37, 99, 235, 0.2)',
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
