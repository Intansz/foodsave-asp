<x-app-layout>
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Tambah produk</h1>
            <p class="mt-1 text-sm text-ink-soft">Tambahkan produk untuk {{ auth()->user()->merchant?->business_name }}
            </p>
        </div>

        <x-ui.card class="p-6 sm:p-8">
            <form method="POST" action="{{ route('mitra.products.store') }}" enctype="multipart/form-data">
                @csrf
                @include('mitra.products._form')
                <div class="mt-8 flex justify-end gap-3 border-t border-gray-200 pt-6">
                    <x-ui.button :href="route('mitra.products.index')" variant="secondary">Batal</x-ui.button>
                    <x-ui.button>Simpan produk</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</x-app-layout>
