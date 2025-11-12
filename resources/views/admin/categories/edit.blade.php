<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Edit Category</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4">
                <a href="{{ route('admin.categories.index') }}" class="monterey-btn-secondary">← Back</a>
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
                <form method="post" action="{{ route('admin.categories.update', $category) }}" class="space-y-5">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                        <input class="mt-1 monterey-input" type="text" name="name" value="{{ old('name', $category->name) }}" required />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slug (optional)</label>
                        <input class="mt-1 monterey-input" type="text" name="slug" value="{{ old('slug', $category->slug) }}" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                        <textarea class="mt-1 monterey-input" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Image (URL)</label>
                            <input class="mt-1 monterey-input" type="text" name="image" value="{{ old('image', $category->image) }}" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Position</label>
                            <input class="mt-1 monterey-input" type="number" name="position" value="{{ old('position', $category->position) }}" />
                        </div>
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.categories.index') }}" class="monterey-btn-secondary">Cancel</a>
                        <button type="submit" class="monterey-btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
