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
        @include('layouts.partials.guest-nav')

        <main class="flex flex-1 items-center justify-center px-4 py-10">
            <div class="w-full max-w-md">
                @isset($heading)
                    <div class="mb-6 text-center">{{ $heading }}</div>
                @endisset
                <x-flash />
                <div class="rounded-card bg-white p-6 shadow-card sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </main>

        @include('layouts.partials.footer')
    </div>
</body>

</html>
