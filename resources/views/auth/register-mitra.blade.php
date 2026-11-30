<x-guest-layout>
    <h1 class="text-lg font-semibold text-gray-800 mb-1">Daftar sebagai mitra</h1>
    <p class="text-sm text-gray-600 mb-4">Akun mitra diperiksa admin sebelum bisa menjual produk.</p>

    <form method="POST" action="{{ route('register.mitra') }}">
        @csrf

        <div>
            <x-input-label for="name" value="Nama penanggung jawab" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                autofocus />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="phone" value="Nomor HP" />
            <x-text-input id="phone" class="block mt-1 w-full" type="tel" name="phone" :value="old('phone')"
                placeholder="081234567890" required />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="business_name" value="Nama usaha" />
            <x-text-input id="business_name" class="block mt-1 w-full" type="text" name="business_name"
                :value="old('business_name')" required />
            <x-input-error :messages="$errors->get('business_name')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="address" value="Alamat usaha (lokasi pickup)" />
            <x-text-input id="address" class="block mt-1 w-full" type="text" name="address" :value="old('address')"
                required />
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div class="mt-4 grid grid-cols-2 gap-3">
            <div>
                <x-input-label for="city" value="Kota" />
                <x-text-input id="city" class="block mt-1 w-full" type="text" name="city" :value="old('city')"
                    required />
                <x-input-error :messages="$errors->get('city')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="province" value="Provinsi" />
                <x-text-input id="province" class="block mt-1 w-full" type="text" name="province" :value="old('province')"
                    required />
                <x-input-error :messages="$errors->get('province')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="password" value="Kata sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                name="password_confirmation" required autocomplete="new-password" />
        </div>

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('register') }}">Daftar sebagai
                konsumen</a>
            <x-primary-button>Daftar mitra</x-primary-button>
        </div>
    </form>
</x-guest-layout>
