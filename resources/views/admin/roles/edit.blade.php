<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">
            Edit Role
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex items-center justify-between monterey-toolbar">
                <a href="{{ route('admin.roles.index') }}" class="monterey-btn-secondary">← Back</a>
                <div class="sticky top-4 z-10">
                    <button form="roleEditForm" type="submit" class="monterey-btn-primary">Save Changes</button>
                </div>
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

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left: Summary -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="monterey-panel p-6">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 rounded-xl bg-white/70 dark:bg-slate-800/60 backdrop-blur-md border border-white/30 dark:border-white/10 text-ink-900 dark:text-gray-100 flex items-center justify-center text-xl font-semibold shadow-soft">
                                {{ Str::of($role->name)->substr(0,1)->upper() }}
                            </div>
                            <div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $role->name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-300">{{ $role->slug ?: '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="monterey-panel p-6">
                        <h4 class="mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">Description</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300 min-h-10">{{ $role->description ?: 'No description' }}</p>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="lg:col-span-2">
                    <form id="roleEditForm" method="post" action="{{ route('admin.roles.update', $role) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="monterey-panel p-6">
                            <h4 class="mb-4 text-sm font-medium text-gray-700 dark:text-gray-200">Basic Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                                    <input class="mt-1 monterey-input" type="text" name="name" value="{{ old('name', $role->name) }}" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Slug (optional)</label>
                                    <input class="mt-1 monterey-input" type="text" name="slug" value="{{ old('slug', $role->slug) }}" />
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description</label>
                                    <textarea class="mt-1 monterey-input" name="description" rows="4">{{ old('description', $role->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.roles.index') }}" class="monterey-btn-secondary">Cancel</a>
                            <button type="submit" class="monterey-btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
