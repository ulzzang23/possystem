<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Social Media</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if(session('success'))
                <div class="rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
            @endif

            <div class="flex items-center justify-between">
                <div class="text-sm text-gray-700 dark:text-gray-200">Connected to profile: <span class="font-semibold">{{ $profile?->profile_name ?? '—' }}</span></div>
                <a href="{{ route('admin.social-media.create') }}" class="monterey-btn-primary">Add Social Media</a>
            </div>

            <div class="monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Icon</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Link</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Description</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($socials as $s)
                            <tr>
                                <td class="px-4 py-3"><img src="{{ $s->image ?: 'https://placehold.co/28x28' }}" class="h-7 w-7 rounded object-cover border border-gray-200 dark:border-gray-700" /></td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $s->name }}</td>
                                <td class="px-4 py-3 text-sm"><a href="{{ $s->link }}" target="_blank" class="text-blue-600">{{ $s->link }}</a></td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $s->description }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.social-media.edit', $s) }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-3 py-1.5 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800">Edit</a>
                                    <form method="post" action="{{ route('admin.social-media.destroy', $s) }}" class="inline" onsubmit="return confirm('Delete this social media?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No social media entries</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-2">{{ $socials->links() }}</div>

            <div class="monterey-panel p-4">
                <div class="font-semibold mb-3 text-gray-800 dark:text-gray-100">Preview</div>
                <div class="flex flex-wrap gap-4">
                    @foreach($socials as $s)
                        <a href="{{ $s->link }}" target="_blank" class="flex items-center gap-2 rounded-lg border border-gray-200 dark:border-gray-700 px-3 py-2 hover:bg-gray-50 dark:hover:bg-gray-900/30">
                            <img src="{{ $s->image ?: 'https://placehold.co/20x20' }}" class="h-5 w-5 rounded" />
                            <span class="text-sm text-gray-800 dark:text-gray-100">{{ $s->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
