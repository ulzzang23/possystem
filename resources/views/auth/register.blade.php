<x-guest-layout>
    <x-slot name="title">Register</x-slot>
    <x-slot name="subtitle">Start by filling the form below</x-slot>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
      @csrf

      <div>
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name" class="block mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
      </div>

      <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" class="block mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" type="email" name="email" :value="old('email')" required autocomplete="username" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <div>
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password" class="block mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" type="password" name="password" required autocomplete="new-password" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
      </div>

      <div>
        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" type="password" name="password_confirmation" required autocomplete="new-password" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
      </div>

      <button class="w-full inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-orange-500 to-orange-300 px-4 py-2.5 text-white font-medium hover:scale-105 hover:shadow-md transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
        {{ __('Register') }}
      </button>
    </form>

    <div class="mt-4 text-center text-sm">
      <span class="text-gray-500">Already registered?</span>
      <a href="{{ route('login') }}" class="ml-1 text-orange-500 hover:text-orange-400 transition-colors duration-200">Login</a>
    </div>
</x-guest-layout>
