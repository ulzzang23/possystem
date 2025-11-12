<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Opname {{ $opname->opname_number }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @php $sum = (float) $opname->details->sum('difference'); @endphp
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Date</div>
                    <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $opname->opname_date?->format('Y-m-d') }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Net Difference</div>
                    <div class="text-lg font-semibold {{ $sum>=0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format($sum,2) }}</div>
                </div>
                <div class="monterey-panel p-4">
                    <div class="text-sm text-gray-600 dark:text-gray-300">Attachment</div>
                    <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{!! $opname->image ? '<a class="text-blue-600" target="_blank" href="'.e($opname->image).'">View</a>' : '-' !!}</div>
                </div>
            </div>

            <div class="monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Product</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">System</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Physical</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Diff</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Note</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @foreach($opname->details as $d)
                        <tr>
                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $d->product?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$d->system_stock,2) }}</td>
                            <td class="px-4 py-3 text-sm text-right text-gray-700 dark:text-gray-200">{{ number_format((float)$d->physical_stock,2) }}</td>
                            <td class="px-4 py-3 text-sm text-right {{ $d->difference>=0 ? 'text-green-600' : 'text-red-600' }}">{{ number_format((float)$d->difference,2) }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $d->description_detail ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                <a href="{{ route('admin.stock-opname.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">Back</a>
                <a href="{{ route('admin.stock-opname.edit', $opname) }}" class="ml-2 monterey-btn-primary">Edit</a>
            </div>
        </div>
    </div>
</x-app-layout>
