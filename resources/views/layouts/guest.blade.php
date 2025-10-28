<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>StudentHub</title>
    <link rel="icon" href="{{ asset('images/studentlogo.png') }}" type="image/png">
    {{-- <title>{{ config('app.name', 'Laravel') }}</title> --}}

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="w-full font-sans text-gray-900 antialiased">
    <div class="min-h-screen w-full flex flex-col sm:justify-center items-center pt-6 sm:pt-0 ">
        {{-- <div>
            <a href="/" wire:navigate>
                <x-application-logo class="w-25 h-25 fill-current text-gray-500" />
            </a>
        </div> --}}

        <div class="w-full shadow-md overflow-hidden sm:rounded-lg">
            {{ $slot }}
        </div>
    </div>
    @livewireScripts
</body>

</html>