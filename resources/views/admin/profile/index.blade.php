<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-ink-900 dark:text-gray-100 leading-tight">Profile & Appearance</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-4">
                @if(session('success'))
                    <div class="rounded-md bg-green-50 dark:bg-green-900/20 px-4 py-3 text-green-800 dark:text-green-200">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="rounded-md bg-red-50 dark:bg-red-900/20 px-4 py-3 text-red-800 dark:text-red-200">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="monterey-panel">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 text-sm font-semibold text-gray-800 dark:text-gray-100">Profile Details</div>
                    <form method="post" action="{{ route('admin.profile.update') }}" class="p-6 space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Name</label>
                                <input type="text" name="profile_name" value="{{ old('profile_name', $profile->profile_name) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Alias</label>
                                <input type="text" name="alias" value="{{ old('alias', $profile->alias) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Identity Number</label>
                                <input type="text" name="identity_number" value="{{ old('identity_number', $profile->identity_number) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Phone</label>
                                <input type="text" name="phone_number" value="{{ old('phone_number', $profile->phone_number) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">WhatsApp</label>
                                <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $profile->whatsapp_number) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                                <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="mt-1 monterey-input" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Address</label>
                                <input type="text" name="address" value="{{ old('address', $profile->address) }}" class="mt-1 monterey-input" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Website</label>
                                <input type="text" name="website" value="{{ old('website', $profile->website) }}" class="mt-1 monterey-input" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description 1</label>
                                <textarea name="description_1" rows="2" class="mt-1 monterey-input">{{ old('description_1', $profile->description_1) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description 2</label>
                                <textarea name="description_2" rows="2" class="mt-1 monterey-input">{{ old('description_2', $profile->description_2) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Description 3</label>
                                <textarea name="description_3" rows="2" class="mt-1 monterey-input">{{ old('description_3', $profile->description_3) }}</textarea>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Logo (URL or data:image)</label>
                                <input type="text" name="logo" value="{{ old('logo', $profile->logo) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Logo (Dark)</label>
                                <input type="text" name="logo_dark" value="{{ old('logo_dark', $profile->logo_dark) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Favicon</label>
                                <input type="text" name="favicon" value="{{ old('favicon', $profile->favicon) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Banner</label>
                                <input type="text" name="banner" value="{{ old('banner', $profile->banner) }}" class="mt-1 monterey-input" />
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Login Background</label>
                                <input type="text" name="login_background" value="{{ old('login_background', $profile->login_background) }}" class="mt-1 monterey-input" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Theme</label>
                                <select name="theme" class="mt-1 monterey-input">
                                    <option value="light" @selected(old('theme', $profile->theme)=='light')>Light</option>
                                    <option value="dark" @selected(old('theme', $profile->theme)=='dark')>Dark</option>
                                    <option value="system" @selected(old('theme', $profile->theme)=='system')>System</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Theme Color</label>
                                <input type="text" name="theme_color" value="{{ old('theme_color', $profile->theme_color) }}" placeholder="#2563eb" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Sidebar Type</label>
                                <select name="sidebar_type" class="mt-1 monterey-input">
                                    <option value="default" @selected(old('sidebar_type', $profile->sidebar_type)=='default')>Default</option>
                                    <option value="compact" @selected(old('sidebar_type', $profile->sidebar_type)=='compact')>Compact</option>
                                    <option value="mini" @selected(old('sidebar_type', $profile->sidebar_type)=='mini')>Mini</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div class="flex items-center gap-2">
                                <input type="hidden" name="boxed_layout" value="0" />
                                <input id="boxed_layout" type="checkbox" name="boxed_layout" value="1" @checked(old('boxed_layout', $profile->boxed_layout)) class="rounded border-gray-300 text-primary-600 focus:ring-primary-600" />
                                <label for="boxed_layout" class="text-sm text-gray-700 dark:text-gray-200">Boxed Layout</label>
                            </div>
                            <div class="flex items-center gap-2">
                                <input type="hidden" name="card_border" value="0" />
                                <input id="card_border" type="checkbox" name="card_border" value="1" @checked(old('card_border', $profile->card_border)) class="rounded border-gray-300 text-primary-600 focus:ring-primary-600" />
                                <label for="card_border" class="text-sm text-gray-700 dark:text-gray-200">Card Border</label>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Direction</label>
                                <select name="direction" class="mt-1 monterey-input">
                                    <option value="ltr" @selected(old('direction', $profile->direction)=='ltr')>LTR</option>
                                    <option value="rtl" @selected(old('direction', $profile->direction)=='rtl')>RTL</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">YouTube Embed (URL or iframe)</label>
                                <input type="text" name="embed_youtube" value="{{ old('embed_youtube', $profile->embed_youtube) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">Google Maps Embed (URL or iframe)</label>
                                <input type="text" name="embed_map" value="{{ old('embed_map', $profile->embed_map) }}" class="mt-1 monterey-input" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">SEO Keywords</label>
                                <input type="text" name="keyword" value="{{ old('keyword', $profile->keyword) }}" class="mt-1 monterey-input" />
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">SEO Description</label>
                                <input type="text" name="keyword_description" value="{{ old('keyword_description', $profile->keyword_description) }}" class="mt-1 monterey-input" />
                            </div>
                        </div>

                        <div class="pt-2 flex items-center justify-end gap-3">
                            <a href="{{ route('admin.social-media.index') }}" class="inline-flex items-center rounded-md border border-gray-300 dark:border-gray-700 px-4 py-2 text-gray-700 dark:text-gray-200">Manage Social Media</a>
                            <button type="submit" class="monterey-btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="space-y-4">
                <div class="monterey-panel">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 text-sm font-semibold text-gray-800 dark:text-gray-100">Live Preview</div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ $profile->logo ?: 'https://placehold.co/64x64' }}" alt="logo" class="h-12 w-12 rounded-lg object-cover border border-gray-200 dark:border-gray-700" />
                            <div>
                                <div class="text-lg font-semibold text-gray-900 dark:text-gray-100">{{ $profile->profile_name ?: 'Your Brand' }}</div>
                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $profile->alias ?: 'Tagline / alias' }}</div>
                            </div>
                        </div>
                        <div class="text-sm text-gray-700 dark:text-gray-200">{{ $profile->address }}</div>
                        <div class="text-sm text-gray-700 dark:text-gray-200">
                            <a class="text-blue-600" href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>
                            · <a class="text-blue-600" href="{{ $profile->website }}" target="_blank">{{ $profile->website }}</a>
                        </div>
                        @if($profile->banner)
                        <img src="{{ $profile->banner }}" class="w-full rounded-lg object-cover border border-gray-200 dark:border-gray-700" />
                        @endif
                        <div class="grid grid-cols-2 gap-3">
                            @if($profile->embed_youtube)
                                <div class="rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                                    {!! Str::startsWith($profile->embed_youtube, '<') ? $profile->embed_youtube : '<iframe class="w-full aspect-video" src="'.e($profile->embed_youtube).'" frameborder="0" allowfullscreen></iframe>' !!}
                                </div>
                            @endif
                            @if($profile->embed_map)
                                <div class="rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700">
                                    {!! Str::startsWith($profile->embed_map, '<') ? $profile->embed_map : '<iframe class="w-full aspect-video" src="'.e($profile->embed_map).'" frameborder="0" allowfullscreen></iframe>' !!}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="monterey-panel">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 text-sm font-semibold text-gray-800 dark:text-gray-100">Branding</div>
                    <div class="p-6 grid grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Favicon</div>
                            <img src="{{ $profile->favicon ?: 'https://placehold.co/64x64' }}" class="h-12 w-12 rounded" />
                        </div>
                        <div>
                            <div class="text-xs text-gray-500 dark:text-gray-400 mb-1">Login Background</div>
                            <img src="{{ $profile->login_background ?: 'https://placehold.co/300x100' }}" class="w-full h-24 object-cover rounded border border-gray-200 dark:border-gray-700" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
