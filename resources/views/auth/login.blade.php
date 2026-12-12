<x-guest-layout>
    <x-slot name="heading">
        <h1 class="text-3xl font-bold text-ink">Masuk ke FoodSave</h1>
        <p class="mt-2 text-ink-soft">Belum punya akun? <a href="{{ route('register') }}"
                class="font-semibold text-brand-dark hover:underline">Daftar</a></p>
    </x-slot>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <x-ui.field label="Email" name="email" :required="true">
            <x-ui.input id="email" type="email" name="email" :value="old('email')" required autofocus
                autocomplete="username" />
        </x-ui.field>

        <x-ui.field label="Kata sandi" name="password" :required="true">
            <x-ui.input id="password" type="password" name="password" required autocomplete="current-password" />
        </x-ui.field>

        <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-ink">
            <input id="remember_me" type="checkbox" name="remember"
                class="rounded border-gray-300 text-brand shadow-sm focus:ring-brand">
            Ingat saya
        </label>

        <x-ui.button class="w-full">Masuk</x-ui.button>

        @if (Route::has('password.request'))
            <p class="text-center text-sm">
                <a href="{{ route('password.request') }}" class="text-ink-soft hover:text-ink hover:underline">Lupa kata
                    sandi?</a>
            </p>
        @endif

        <p class="text-center text-sm text-ink-soft">Punya usaha kuliner? <a href="{{ route('register.mitra') }}"
                class="font-semibold text-brand-dark hover:underline">Daftar sebagai mitra</a></p>
    </form>
</x-guest-layout>
