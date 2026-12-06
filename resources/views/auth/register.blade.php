<x-guest-layout>
    <x-slot name="heading">
        <h1 class="text-3xl font-bold text-ink">Buat akun FoodSave</h1>
        <p class="mt-2 text-ink-soft">Sudah punya akun? <a href="{{ route('login') }}"
                class="font-semibold text-brand-dark hover:underline">Masuk</a></p>
    </x-slot>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <x-ui.field label="Nama lengkap" name="name" :required="true">
            <x-ui.input id="name" type="text" name="name" :value="old('name')" required autofocus
                autocomplete="name" />
        </x-ui.field>

        <x-ui.field label="Email" name="email" :required="true">
            <x-ui.input id="email" type="email" name="email" :value="old('email')" required
                autocomplete="username" />
        </x-ui.field>

        <x-ui.field label="Nomor HP" name="phone" :required="true" hint="Contoh: 081234567890">
            <x-ui.input id="phone" type="tel" name="phone" inputmode="numeric" :value="old('phone')"
                placeholder="081234567890" required autocomplete="tel" /> required autocomplete="tel" />
        </x-ui.field>

        <x-ui.field label="Kata sandi" name="password" :required="true">
            <x-ui.input id="password" type="password" name="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.field label="Konfirmasi kata sandi" name="password_confirmation" :required="true">
            <x-ui.input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" />
        </x-ui.field>

        <x-ui.button class="w-full">Daftar</x-ui.button>

        <p class="text-center text-sm text-ink-soft">Punya usaha kuliner? <a href="{{ route('register.mitra') }}"
                class="font-semibold text-brand-dark hover:underline">Daftar sebagai mitra</a></p>
    </form>
</x-guest-layout>
