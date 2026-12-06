<x-guest-layout>
    <x-slot name="heading">
        <h1 class="text-3xl font-bold text-ink">Daftar sebagai mitra</h1>
        <p class="mt-2 text-ink-soft">Sudah punya akun? <a href="{{ route('login') }}"
                class="font-semibold text-brand-dark hover:underline">Masuk</a></p>
    </x-slot>

    <form method="POST" action="{{ route('register.mitra') }}" class="space-y-5">
        @csrf

        <h2 class="text-base font-semibold text-ink">Data akun</h2>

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
                placeholder="081234567890" required autocomplete="tel"/>
        </x-ui.field>

        <x-ui.field label="Kata sandi" name="password" :required="true">
            <x-ui.input id="password" type="password" name="password" required autocomplete="new-password" />
        </x-ui.field>

        <x-ui.field label="Konfirmasi kata sandi" name="password_confirmation" :required="true">
            <x-ui.input id="password_confirmation" type="password" name="password_confirmation" required
                autocomplete="new-password" />
        </x-ui.field>

        <h2 class="border-t border-gray-200 pt-5 text-base font-semibold text-ink">Data usaha</h2>

        <x-ui.field label="Nama usaha" name="business_name" :required="true">
            <x-ui.input id="business_name" type="text" name="business_name" :value="old('business_name')" required />
        </x-ui.field>

        <x-ui.field label="Alamat usaha" name="address" :required="true">
            <x-ui.input id="address" type="text" name="address" :value="old('address')" required
                autocomplete="street-address" />
        </x-ui.field>

        <div class="grid gap-5 sm:grid-cols-2">
            <x-ui.field label="Kota" name="city" :required="true">
                <x-ui.input id="city" type="text" name="city" :value="old('city')" list="daftar-kota"
                    autocomplete="off" required />
                <datalist id="daftar-kota">
                    @foreach ($cities as $city)
                        <option value="{{ $city }}"></option>
                    @endforeach
                </datalist>
            </x-ui.field>
            <x-ui.field label="Provinsi" name="province" :required="true">
                <x-ui.input id="province" type="text" name="province" :value="old('province')" list="daftar-provinsi"
                    autocomplete="off" required />
                <datalist id="daftar-provinsi">
                    @foreach ($provinces as $province)
                        <option value="{{ $province }}"></option>
                    @endforeach
                </datalist>
            </x-ui.field>
        </div>
        <p class="text-xs text-ink-soft">Pilih dari saran bila wilayahmu sudah ada, agar ejaan kota dan provinsi
            seragam.</p>

        <p class="text-sm text-ink-soft">Setelah mendaftar, akunmu akan diperiksa oleh admin FoodSave.</p>

        <x-ui.button class="w-full">Daftar sebagai mitra</x-ui.button>
    </form>
</x-guest-layout>
