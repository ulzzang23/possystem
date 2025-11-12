<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Profit & Loss</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="monterey-panel p-4">
                <form method="get" action="{{ route('admin.reports.profit_loss') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <div class="sm:col-span-2 flex gap-2">
                        <button class="monterey-btn-primary">Apply</button>
                        <a href="{{ route('admin.reports.export', ['type' => 'profit-loss-csv', 'from' => $from, 'to' => $to]) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Export CSV</a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Revenue</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format((float)$revenue,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Cost</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format((float)$cost,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Gross Profit</div>
                    <div class="text-2xl font-bold {{ $grossProfit>=0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format((float)$grossProfit,2) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Other In (+)</div>
                    <div class="text-2xl font-bold text-green-600">{{ number_format((float)$plIn,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Other Out (-)</div>
                    <div class="text-2xl font-bold text-red-600">{{ number_format((float)$plOut,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Net Income</div>
                    <div class="text-2xl font-bold {{ $netIncome>=0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format((float)$netIncome,2) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="monterey-panel p-4">
                    <div class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Monthly Revenue</div>
                    <canvas id="revenueChart" height="110"></canvas>
                </div>
                <div class="monterey-panel p-4">
                    <div class="font-semibold mb-2 text-gray-800 dark:text-gray-100">Monthly Cost</div>
                    <canvas id="costChart" height="110"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const rLabels = @json($monthly->pluck('ym'));
        const rData = @json($monthly->pluck('revenue'));
        new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: { labels: rLabels, datasets: [{ label: 'Revenue', data: rData, backgroundColor: 'rgba(37, 99, 235, 0.5)' }] },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
        const cLabels = @json($monthlyCost->pluck('ym'));
        const cData = @json($monthlyCost->pluck('cost'));
        new Chart(document.getElementById('costChart'), {
            type: 'bar',
            data: { labels: cLabels, datasets: [{ label: 'Cost', data: cData, backgroundColor: 'rgba(239,68,68,0.5)' }] },
            options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    </script>
</x-app-layout>
