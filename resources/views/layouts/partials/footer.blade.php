<footer class="mt-auto border-t border-gray-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-8 px-4 py-8 sm:px-6 md:flex-row md:justify-between lg:px-8">
        <div class="max-w-md">
            <x-logo class="h-10 w-auto" />
            <p class="mt-4 text-sm text-ink-soft">Marketplace makanan surplus layak konsumsi dari kafe, bakery, dan UMKM
                kuliner di berbagai wilayah. Pembayaran dilakukan langsung kepada mitra.</p>
        </div>
        <div class="grid grid-cols-2 gap-x-16 gap-y-2 text-sm text-ink-soft">
            <a href="{{ route('catalog.index') }}" class="hover:text-ink">Jelajahi Makanan</a>
            @guest
                <a href="{{ route('register.mitra') }}" class="hover:text-ink">Jadi Mitra</a>
            @else
                <span></span>
            @endguest
            <a href="{{ url('/') }}#cara-kerja" class="hover:text-ink">Cara Kerja</a>
            @guest
                <a href="{{ route('login') }}" class="hover:text-ink">Masuk</a>
            @endguest
        </div>
    </div>
    <div class="border-t border-gray-200">
        <p class="mx-auto max-w-7xl px-4 py-4 text-sm text-ink-soft sm:px-6 lg:px-8">&copy; {{ date('Y') }}
            FoodSave, Selamatkan makanan, hemat pengeluaran.</p>
    </div>
</footer>
