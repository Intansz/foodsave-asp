<header x-data="{ open: false }" class="border-b border-gray-200 bg-white">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="{{ url('/') }}" class="text-xl font-bold text-brand">FoodSave</a>
            <nav class="hidden items-center gap-1 sm:flex">
                <a href="{{ route('catalog.index') }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-ink-soft transition hover:bg-gray-100 hover:text-ink">Jelajahi</a>
                <a href="{{ url('/') }}#cara-kerja"
                    class="rounded-lg px-3 py-2 text-sm font-medium text-ink-soft transition hover:bg-gray-100 hover:text-ink">Cara
                    Kerja</a>
            </nav>
        </div>

        <div class="hidden items-center gap-2 sm:flex">
            <x-ui.button :href="route('login')" variant="secondary" size="sm">Masuk</x-ui.button>
            <x-ui.button :href="route('register')" size="sm">Daftar</x-ui.button>
        </div>

        <button type="button" @click="open = ! open"
            class="inline-flex items-center justify-center rounded-lg p-2 text-ink-soft hover:bg-gray-100 sm:hidden"
            aria-label="Buka menu">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden border-t border-gray-200 px-4 py-3 sm:hidden">
        <div class="space-y-1">
            <a href="{{ route('catalog.index') }}"
                class="block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-gray-100">Jelajahi</a>
            <a href="{{ url('/') }}#cara-kerja"
                class="block rounded-lg px-3 py-2 text-sm font-medium text-ink hover:bg-gray-100">Cara Kerja</a>
        </div>
        <div class="mt-3 flex gap-2">
            <x-ui.button :href="route('login')" variant="secondary" size="sm" class="flex-1">Masuk</x-ui.button>
            <x-ui.button :href="route('register')" size="sm" class="flex-1">Daftar</x-ui.button>
        </div>
    </div>
</header>
