@php
    $user = auth()->user();
    $links = [];
    if ($user->hasRole('konsumen')) {
        $links[] = ['Jelajahi', route('catalog.index'), ['catalog.*']];
        $links[] = ['Cara Kerja', url('/') . '#cara-kerja', []];
        $links[] = ['Pesanan saya', route('konsumen.orders.index'), ['konsumen.orders.*']];
    }
    if ($user->hasRole('mitra') || $user->hasRole('admin')) {
        $links[] = ['Dashboard', route('dashboard'), ['dashboard', 'mitra.dashboard', 'admin.dashboard']];
    }
    if ($user->hasRole('mitra')) {
        $links[] = ['Produk saya', route('mitra.products.index'), ['mitra.products.*']];
        $links[] = ['Pesanan masuk', route('mitra.orders.index'), ['mitra.orders.*']];
        $links[] = ['Tagihan', route('mitra.tagihan.index'), ['mitra.tagihan.*']];
    }
    if ($user->hasRole('admin')) {
        $links[] = ['Verifikasi mitra', route('admin.merchants.index'), ['admin.merchants.*']];
        $links[] = ['Settlement', route('admin.settlement.index'), ['admin.settlement.*']];
    }
@endphp

<nav x-data="{ open: false, menu: false }" class="border-b border-gray-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <div class="flex flex-1 items-center">
                <a href="{{ route('dashboard') }}" class="shrink-0"><x-logo /></a>
                <div class="flex-1 items-center justify-center gap-1 sm:flex">
                    @foreach ($links as [$label, $url, $patterns])
                        @php $active = request()->routeIs(...$patterns); @endphp
                        <a href="{{ $url }}" @class([
                            'rounded-lg px-3 py-2 text-sm font-medium transition',
                            'bg-brand-soft text-brand' => $active,
                            'text-ink-soft hover:bg-gray-100 hover:text-ink' => !$active,
                        ])>{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            {{-- Menu akun (layar lebar) --}}
            <div class="relative hidden sm:block" @click.outside="menu = false">
                <button type="button" @click="menu = ! menu"
                    class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-gray-100">
                    <span
                        class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-soft text-sm font-semibold text-brand">{{ mb_substr($user->name, 0, 1) }}</span>
                    {{ $user->name }}
                    <svg class="h-4 w-4 text-ink-soft" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
                <div :class="{ 'block': menu, 'hidden': !menu }"
                    class="absolute right-0 z-20 mt-2 hidden w-48 rounded-card bg-white py-1 shadow-card ring-1 ring-black/5">
                    <a href="{{ route('profile.edit') }}"
                        class="block px-4 py-2 text-sm text-ink hover:bg-gray-100">Profil</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="block w-full px-4 py-2 text-left text-sm text-ink hover:bg-gray-100">Keluar</button>
                    </form>
                </div>
            </div>

            {{-- Tombol hamburger (ponsel) --}}
            <button type="button" @click="open = ! open"
                class="inline-flex items-center justify-center rounded-lg p-2 text-ink-soft hover:bg-gray-100 sm:hidden"
                aria-label="Buka menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu ponsel --}}
    <div :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-gray-200 sm:hidden">
        <div class="space-y-1 px-4 py-3">
            @foreach ($links as [$label, $url, $patterns])
                @php $active = request()->routeIs(...$patterns); @endphp
                <a href="{{ $url }}" @class([
                    'block rounded-lg px-3 py-2 text-sm font-medium',
                    'bg-brand-soft text-brand' => $active,
                    'text-ink hover:bg-gray-100' => !$active,
                ])>{{ $label }}</a>
            @endforeach
        </div>
        <div class="border-t border-gray-200 px-4 py-3">
            <p class="text-sm font-medium text-ink">{{ $user->name }}</p>
            <p class="text-xs text-ink-soft">{{ $user->email }}</p>
            <div class="mt-2 space-y-1">
                <a href="{{ route('profile.edit') }}"
                    class="block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-gray-100">Profil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-ink hover:bg-gray-100">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</nav>
