<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Reports</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="monterey-panel p-4">
                <form method="get" action="{{ route('admin.reports.index') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-3">
                    <input type="date" name="from" value="{{ $from }}" class="monterey-input" />
                    <input type="date" name="to" value="{{ $to }}" class="monterey-input" />
                    <input type="hidden" name="tab" value="{{ $tab }}" />
                    <div class="sm:col-span-2 flex gap-2">
                        <button class="monterey-btn-primary">Apply</button>
                        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Reset</a>
                    </div>
                </form>
            </div>

            <div class="monterey-panel">
                <nav class="flex flex-wrap gap-2 p-3 border-b border-gray-200 dark:border-gray-700">
                    <a href="{{ route('admin.reports.sales', compact('from','to')) }}" class="px-4 py-2 rounded-md {{ request()->routeIs('admin.reports.sales') ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-900/40 text-gray-700 dark:text-gray-200' }}">Sales</a>
                    <a href="{{ route('admin.reports.purchases', compact('from','to')) }}" class="px-4 py-2 rounded-md {{ request()->routeIs('admin.reports.purchases') ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-900/40 text-gray-700 dark:text-gray-200' }}">Purchases</a>
                    <a href="{{ route('admin.reports.profit_loss', compact('from','to')) }}" class="px-4 py-2 rounded-md {{ request()->routeIs('admin.reports.profit_loss') ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-900/40 text-gray-700 dark:text-gray-200' }}">Profit & Loss</a>
                    <a href="{{ route('admin.reports.logs', compact('from','to')) }}" class="px-4 py-2 rounded-md {{ request()->routeIs('admin.reports.logs') ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-900/40 text-gray-700 dark:text-gray-200' }}">Logs</a>
                </nav>
                <div class="p-6 text-sm text-gray-600 dark:text-gray-300">
                    Select a tab above to view report details.
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
