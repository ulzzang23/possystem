<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Edit Social Media</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 dark:bg-red-900/20 px-4 py-3 text-red-800 dark:text-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="monterey-panel p-6">
                <form method="post" action="{{ route('admin.social-media.update', $social) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                            <input type="text" name="name" value="{{ old('name', $social->name) }}" required class="mt-1 monterey-input" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Link</label>
                            <input type="text" name="link" value="{{ old('link', $social->link) }}" class="mt-1 monterey-input" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                        <textarea name="description" rows="2" class="mt-1 monterey-input">{{ old('description', $social->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Icon/Image (URL or data:image)</label>
                        <input type="text" name="image" value="{{ old('image', $social->image) }}" class="mt-1 monterey-input" />
                    </div>

                    <div class="pt-2 flex items-center justify-end gap-3">
                        <a href="{{ route('admin.social-media.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Cancel</a>
                        <button type="submit" class="monterey-btn-primary">Update</button>
                    </div>
                </form>
            </div>

            <div class="mt-6 monterey-panel p-6">
                <div class="font-semibold mb-3 text-gray-800 dark:text-gray-100">Preview</div>
                <div class="flex items-center gap-3">
                    <img src="{{ old('image', $social->image) ?: 'https://placehold.co/32x32' }}" class="h-8 w-8 rounded object-cover border border-gray-200 dark:border-gray-700" />
                    <div>
                        <div class="text-gray-900 dark:text-gray-100">{{ old('name', $social->name) }}</div>
                        <div class="text-sm text-blue-600">{{ old('link', $social->link) }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400">{{ old('description', $social->description) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
