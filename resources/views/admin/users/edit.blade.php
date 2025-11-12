<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">
            Edit User
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 flex items-center justify-between monterey-toolbar">
                <a href="{{ route('admin.users.index') }}" class="monterey-btn-secondary">← Back</a>
                <div class="sticky top-4 z-10">
                    <button form="userEditForm" type="submit" class="monterey-btn-primary">Save Changes</button>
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
                <!-- Left: Profile & Status -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="monterey-panel p-6">
                        <div class="flex items-center gap-4">
                            <div class="h-16 w-16 rounded-full bg-white/70 dark:bg-slate-800/60 backdrop-blur-md border border-white/30 dark:border-white/10 text-ink-900 dark:text-gray-100 flex items-center justify-center text-xl font-semibold shadow-soft">
                                {{ Str::of($user->name)->substr(0,1)->upper() }}
                            </div>
                            <div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-300">{{ $user->email ?: '—' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="monterey-panel p-6">
                        <h4 class="mb-4 text-sm font-medium text-gray-700 dark:text-gray-200">Status</h4>
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm text-gray-600 dark:text-gray-300 mb-1">Account Status</label>
                                <select form="userEditForm" name="status" class="monterey-input">
                                    <option value="1" @selected(old('status', (string)$user->status)==='1')>Active</option>
                                    <option value="0" @selected(old('status', (string)$user->status)==='0')>Inactive</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 dark:text-gray-300 mb-1">Display on App</label>
                                <select form="userEditForm" name="status_display" class="monterey-input">
                                    <option value="1" @selected(old('status_display', (string)$user->status_display)==='1')>Yes</option>
                                    <option value="0" @selected(old('status_display', (string)$user->status_display)==='0')>No</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Form -->
                <div class="lg:col-span-2">
                    <form id="userEditForm" method="post" action="{{ route('admin.users.update', $user) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="monterey-panel p-6">
                            <h4 class="mb-4 text-sm font-medium text-gray-700 dark:text-gray-200">Basic Information</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                                    <input class="mt-1 monterey-input" type="text" name="name" value="{{ old('name', $user->name) }}" required />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Username</label>
                                    <input class="mt-1 monterey-input" type="text" name="username" value="{{ old('username', $user->username) }}" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                                    <input class="mt-1 monterey-input" type="email" name="email" value="{{ old('email', $user->email) }}" />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Password (leave blank to keep current)</label>
                                    <input class="mt-1 monterey-input" type="password" name="password" />
                                </div>
                            </div>
                        </div>

                        <div class="monterey-panel p-6">
                            <h4 class="mb-4 text-sm font-medium text-gray-700 dark:text-gray-200">Role</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Role</label>
                                    <select name="role_id" class="mt-1 monterey-input">
                                        <option value="">— Select role —</option>
                                        @foreach($roles as $role)
                                            <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id)==$role->id)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3">
                            <a href="{{ route('admin.users.index') }}" class="monterey-btn-secondary">Cancel</a>
                            <button type="submit" class="monterey-btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
