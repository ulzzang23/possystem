<x-guest-layout>
    <x-slot name="title">Atmin Telah Datang☠️</x-slot>
    <x-slot name="subtitle">Login dulu lekku</x-slot>
    @if (session('status'))
      <div class="mb-4 rounded-md bg-white/70 px-4 py-3 text-sm text-gray-700 shadow-sm">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
      @csrf

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input id="email" name="email" type="email" autocomplete="username" required autofocus value="{{ old('email') }}"
               class="mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" />
        @error('email')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div>
        <div class="flex items-center justify-between">
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-sm text-orange-500 hover:text-orange-400 transition-colors duration-200">Forgot?</a>
          @endif
        </div>
        <input id="password" name="password" type="password" autocomplete="current-password" required
               class="mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" />
        @error('password')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <div class="flex items-center justify-between">
        <label for="remember_me" class="inline-flex items-center gap-2">
          <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400" />
          <span class="text-sm text-gray-600">Remember me</span>
        </label>
      </div>

      <button type="submit" class="w-full inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-orange-500 to-orange-300 px-4 py-2.5 font-medium text-white hover:scale-105 hover:shadow-md transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
        Sign in
      </button>

      <div class="pt-1 text-center text-sm text-gray-500">
        Don’t have an account?
        @if (Route::has('register'))
          <a href="{{ route('register') }}" class="font-medium text-orange-500 hover:text-orange-400 transition-colors duration-200">Create one</a>
        @endif
      </div>
    </form>
</x-guest-layout>
