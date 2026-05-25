<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title') | {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="antialiased">
<div class="relative flex items-top justify-center min-h-screen bg-zinc-100 sm:items-center sm:pt-0">
    <div class="border border-gray-300 rounded-lg overflow-hidden shadow max-w-xl mx-auto sm:px-6 lg:px-8 ">
        <div class="flex items-center sm:justify-start -ml-8">
            <div class="text-5xl text-amber-200 border-r p-4 px-8 border-zinc-400 tracking-wider bg-amber-600">
                @yield('code')
            </div>

            <div class="ml-4 px-8 text-5xl text-zinc-500 uppercase tracking-wider">
                @yield('message')
        <p class="text-sm pt-2 flex justify-between">
            <a href="{{ route('home') }}" class="transition duration-500 hover:text-amber-800 mr-2">Back to Home</a>
        </p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
