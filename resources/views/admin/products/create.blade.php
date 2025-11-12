<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Create Product</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.products.index') }}" class="monterey-btn-secondary">← Back</a>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/20 px-4 py-3 text-red-800 dark:text-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden monterey-panel p-6">
                <form method="post" action="{{ route('admin.products.store') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                            <input class="mt-1 monterey-input" type="text" name="name" value="{{ old('name') }}" required />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slug (optional)</label>
                            <input class="mt-1 monterey-input" type="text" name="slug" value="{{ old('slug') }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Product Code</label>
                            <input class="mt-1 monterey-input" type="text" name="product_code" value="{{ old('product_code') }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Barcode</label>
                            <input class="mt-1 monterey-input" type="text" name="barcode" value="{{ old('barcode') }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Category</label>
                            <select name="category_id" class="mt-1 monterey-input">
                                <option value="">— Select category —</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" @selected(old('category_id')==$cat->id)>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Image (URL)</label>
                            <input class="mt-1 monterey-input" type="text" name="image" value="{{ old('image') }}" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                        <textarea class="mt-1 monterey-input" name="description" rows="4">{{ old('description') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Active</label>
                            <select name="status_active" class="mt-1 monterey-input">
                                <option value="1" @selected(old('status_active','1')==='1')>Yes</option>
                                <option value="0" @selected(old('status_active')==='0')>No</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Display</label>
                            <select name="status_display" class="mt-1 monterey-input">
                                <option value="1" @selected(old('status_display','1')==='1')>Yes</option>
                                <option value="0" @selected(old('status_display')==='0')>No</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Discount</label>
                            <select name="status_discount" class="mt-1 monterey-input">
                                <option value="0" @selected(old('status_discount','0')==='0')>No</option>
                                <option value="1" @selected(old('status_discount')==='1')>Yes</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Position</label>
                            <input class="mt-1 monterey-input" type="number" name="position" value="{{ old('position') }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Base Unit ID</label>
                            <input class="mt-1 monterey-input" type="number" name="base_unit_id" value="{{ old('base_unit_id') }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Base Stock</label>
                            <input class="mt-1 monterey-input" type="number" step="0.01" name="base_stock" value="{{ old('base_stock') }}" />
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="monterey-btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
