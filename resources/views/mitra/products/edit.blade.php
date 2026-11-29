<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ubah produk</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('mitra.products.update', $product->product_id) }}" enctype="multipart/form-data" class="bg-white p-6 shadow-sm sm:rounded-lg">
                @csrf
                @method('PUT')
                @include('mitra.products._form')
                <div class="mt-6 flex gap-3">
                    <x-primary-button>Simpan perubahan</x-primary-button>
                    <a href="{{ route('mitra.products.index') }}" class="self-center text-sm text-gray-600">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>