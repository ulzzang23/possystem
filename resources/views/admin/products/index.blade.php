<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Products</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 monterey-card px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="mb-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                <form method="get" action="{{ route('admin.products.index') }}" class="col-span-2 flex gap-2">
                    <input class="monterey-input" type="text" name="q" value="{{ $q }}" placeholder="Search name/code/barcode" />
                    <select name="category_id" class="monterey-input w-48">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected($categoryId==$cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button class="monterey-btn-primary">Filter</button>
                </form>
                <div class="flex justify-start sm:justify-end gap-2">
                    <a href="{{ route('admin.categories.index') }}" class="monterey-btn-secondary">Categories</a>
                    <a href="{{ route('admin.products.create') }}" class="monterey-btn-primary">Create Product</a>
                </div>
            </div>

            <div class="overflow-hidden monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Code</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Category</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Active</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($products as $product)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $product->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $product->product_code ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $product->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $product->category?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">
                                    <span class="monterey-badge-success">{{ $product->status_active ? 'Yes' : 'No' }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="monterey-btn-secondary px-3 py-1.5 text-sm">Edit</a>
                                    <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No products found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
