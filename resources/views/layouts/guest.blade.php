<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-400 via-pink-200 to-white">

    <div class="flex w-full max-w-5xl bg-white/70 backdrop-blur-md shadow-2xl rounded-2xl overflow-hidden transition-all">
      
      {{-- LEFT SIDE (FORM) --}}
      <div class="w-full md:w-1/2 flex flex-col justify-center px-6 sm:px-10 md:px-12 py-10 md:py-16">
        <div>
          <h2 class="text-3xl font-semibold text-gray-800 mb-2">{{ isset($title) ? $title : 'Welcome back 👋' }}</h2>
          <p class="text-sm text-gray-500 mb-8">{{ isset($subtitle) ? $subtitle : 'Please sign in to continue to your dashboard.' }}</p>
        </div>

        <div>
          {{ $slot }}
        </div>
      </div>

      {{-- RIGHT SIDE (GRADIENT DECOR) --}}
      <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-orange-500 via-pink-400 to-white items-center justify-center p-8"></div>
    </div>

  </body>
</html>
