<x-guest-layout>
    <x-slot name="title">Forgot password</x-slot>
    <x-slot name="subtitle">Enter your email to receive a reset link</x-slot>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
      @csrf

      <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" class="block mt-1 w-full rounded-xl border border-gray-200 placeholder-gray-400 shadow-md px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" type="email" name="email" :value="old('email')" required autofocus />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <button class="w-full inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-orange-500 to-orange-300 px-4 py-2.5 text-white font-medium hover:scale-105 hover:shadow-md transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-orange-400 focus:ring-offset-2">
        {{ __('Email Password Reset Link') }}
      </button>
    </form>

    <div class="mt-4 text-center">
      <a href="{{ route('login') }}" class="text-sm text-orange-500 hover:text-orange-400 transition-colors duration-200">Back to login</a>
    </div>
</x-guest-layout>
