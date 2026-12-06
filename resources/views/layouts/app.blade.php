<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'FoodSave' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-canvas font-sans text-ink antialiased">
    <div class="flex min-h-screen flex-col">
        @auth
            @include('layouts.navigation')
        @else
            @include('layouts.partials.guest-nav')
        @endauth

        @isset($header)
            <header class="border-b border-gray-200 bg-white">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
        @endisset

        @if (session('success') || session('error'))
            <div class="mx-auto w-full max-w-7xl px-4 pt-6 sm:px-6 lg:px-8">
                <x-flash />
            </div>
        @endif

        <main class="flex-1">
            {{ $slot }}
        </main>

        @include('layouts.partials.footer')
    </div>
</body>

</html>
