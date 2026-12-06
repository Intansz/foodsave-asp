<x-app-layout>
    @php
        $langkah = [
            [
                '1. Temukan',
                'Cari makanan surplus. Harga, stok, dan jam ambil terlihat langsung.',
                '<circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/>',
            ],
            [
                '2. Pesan',
                'Buat pesanan untuk mengamankan stok. Tidak ada pembayaran lewat FoodSave.',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M6 8h12l-1 12H7L6 8z"/><path stroke-linecap="round" d="M9 8V6a3 3 0 0 1 6 0v2"/>',
            ],
            [
                '3. Ambil & bayar ke mitra',
                'Datang ke lokasi mitra sebelum waktu berakhir, lalu bayar langsung di tempat.',
                '<rect x="3" y="6" width="18" height="14" rx="3"/><path stroke-linecap="round" d="M3 10h18"/><circle cx="16" cy="15" r="1"/>',
            ],
        ];
    @endphp

    <div class="mx-auto max-w-7xl px-4 pb-14 sm:px-6 lg:px-8">

        {{-- Hero --}}
        <section class="grid items-center gap-8 py-10 md:grid-cols-2 md:py-16">
            <div>
                <h1 class="text-4xl font-bold leading-tight text-ink sm:text-5xl">
                    Selamatkan Makanan, <span class="text-brand">Hemat Pengeluaran</span>
                </h1>
                <p class="mt-5 text-lg text-ink-soft">Makanan surplus layak konsumsi dari kafe, bakery, dan UMKM kuliner
                    dengan harga lebih hemat.</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <x-ui.button :href="route('catalog.index')" class="gap-2">
                        Jelajahi Makanan
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                            aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                        </svg>
                    </x-ui.button>
                    @guest
                        <x-ui.button :href="route('register.mitra')" variant="secondary">Jadi Mitra</x-ui.button>
                    @endguest
                </div>
            </div>
            <img src="{{ asset('images/hero.jpg') }}" alt="Aneka makanan surplus dari mitra FoodSave"
                class="aspect-[3/2] w-full object-cover" width="678" height="452">
        </section>

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('catalog.index') }}" role="search">
            <div class="flex items-center gap-3 rounded-card bg-white p-2 pl-4 shadow-card">
                <svg class="h-5 w-5 shrink-0 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                </svg>
                <label for="q-beranda" class="sr-only">Cari makanan</label>
                <input id="q-beranda" name="q" placeholder="Cari makanan"
                    class="min-w-0 flex-1 border-0 bg-transparent p-0 text-ink placeholder:text-ink-soft focus:ring-0">
                <x-ui.button>Cari</x-ui.button>
            </div>
        </form>
        <p class="mt-3 flex items-center gap-2 text-sm text-ink-soft">
            <svg class="h-4 w-4 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                aria-hidden="true">
                <rect x="3" y="6" width="18" height="14" rx="3" />
                <path stroke-linecap="round" d="M3 10h18" />
            </svg>
            Bayar langsung ke mitra saat mengambil makanan
        </p>

        {{-- Makanan Tersedia --}}
        <section class="mt-12">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-ink">Makanan Tersedia</h2>
                    <p class="text-sm text-ink-soft">Stok terbatas, ambil sebelum waktunya habis</p>
                </div>
                <a href="{{ route('catalog.index') }}"
                    class="shrink-0 text-sm font-semibold text-brand hover:underline">Lihat Semua</a>
            </div>

            <div class="mt-5">
                @if ($products->count())
                    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($products as $p)
                            <x-product-card :product="$p" />
                        @endforeach
                    </div>
                @else
                    <div class="rounded-card bg-white px-6 py-12 text-center shadow-card">
                        <div
                            class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-brand-soft text-brand">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="1.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M20 4C10 4 5 10 5 17c0 1 .2 2 .5 3 .9.3 2 .5 3 .5C15 20.5 20 15 20 4z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 20C8 14 12 10 16 8" />
                            </svg>
                        </div>
                        <p class="mt-4 text-lg font-semibold text-ink">Belum ada makanan surplus</p>
                        <p class="mt-1 text-sm text-ink-soft">Mitra belum memasang penawaran hari ini. Coba cek lagi
                            nanti.</p>
                    </div>
                @endif
            </div>
        </section>

        {{-- Cara kerja --}}
        <section id="cara-kerja" class="mt-14">
            <h2 class="text-xl font-bold text-ink">Cara kerja FoodSave</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-3">
                @foreach ($langkah as [$judul, $isi, $ikon])
                    <x-ui.card class="p-6">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-soft text-brand">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                stroke-width="2" aria-hidden="true">{!! $ikon !!}</svg>
                        </div>
                        <h3 class="mt-4 text-lg font-semibold text-ink">{{ $judul }}</h3>
                        <p class="mt-1 text-sm text-ink-soft">{{ $isi }}</p>
                    </x-ui.card>
                @endforeach
            </div>
        </section>

        {{-- Ajakan mitra (hanya tamu; route daftar mitra khusus tamu) --}}
        @guest
            <section
                class="mt-14 flex flex-col gap-6 rounded-card bg-brand p-8 text-white md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-2xl font-bold">Punya makanan yang tidak habis hari ini?</h2>
                    <p class="mt-1 text-white/85">Jual sebagai surplus, kurangi kerugian, dan jangkau pelanggan baru.</p>
                </div>
                <a href="{{ route('register.mitra') }}"
                    class="inline-flex shrink-0 items-center justify-center rounded-btn bg-white px-6 py-3 font-semibold text-brand transition hover:bg-brand-soft">Daftar
                    sebagai Mitra</a>
            </section>
        @endguest
    </div>
</x-app-layout>
