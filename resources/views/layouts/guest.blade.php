<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Hotel Task Tracker') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-tr from-slate-900 via-indigo-950 to-slate-900 relative overflow-hidden">
            
            <div class="absolute top-[-10%] left-[-10%] w-[400px] h-[400px] rounded-full bg-blue-500/10 blur-[120px] pointer-events-none"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[400px] h-[400px] rounded-full bg-indigo-500/10 blur-[120px] pointer-events-none"></div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-10 bg-white/80 backdrop-blur-md shadow-2xl border border-white/20 sm:rounded-2xl transition-all duration-300 hover:shadow-indigo-500/5 z-10">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>