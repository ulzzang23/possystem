<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">
            Users Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 monterey-card px-4 py-3 text-green-800 dark:text-green-200">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-4 monterey-toolbar justify-between flex-col sm:flex-row">
                <form method="get" action="{{ route('admin.users.index') }}" class="flex w-full sm:w-auto gap-2">
                    <input class="monterey-input sm:w-72" type="text" name="q" value="{{ $q }}" placeholder="Search name/username/email" />
                    <button class="monterey-btn-primary">Search</button>
                </form>
                <div class="flex gap-2">
                    <a href="{{ route('admin.users.create') }}" class="monterey-btn-primary">Create User</a>
                    <a href="{{ route('admin.roles.index') }}" class="monterey-btn-secondary">Manage Roles</a>
                    <a href="{{ route('dashboard') }}" class="monterey-btn-secondary">Dashboard</a>
                </div>
            </div>

            <div class="overflow-hidden monterey-panel">
                <table class="min-w-full divide-y divide-white/10 dark:divide-white/10">
                    <thead class="bg-white/40 dark:bg-slate-900/20">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">#</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Name</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Username</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Email</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Role</th>
                            <th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Status</th>
                            <th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-600 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/10 dark:divide-white/10">
                        @forelse($users as $user)
                            <tr>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $user->id }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $user->username }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $user->email }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">{{ $user->role?->name ?? '-' }}</td>
                                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-200">
                                    <span class="monterey-badge-success">{{ $user->status ? 'Active' : 'Inactive' }}</span>
                                    <span class="ml-2 monterey-badge">Display: {{ $user->status_display ? 'Yes' : 'No' }}</span>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="monterey-btn-secondary px-3 py-1.5 text-sm">Edit</a>
                                    <form method="post" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="monterey-btn-danger px-3 py-1.5 text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500 dark:text-gray-300">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
