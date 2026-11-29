@php $p = $product ?? null; @endphp
<div class="space-y-4">
    <div>
        <x-input-label for="product_name" value="Nama produk" />
        <x-text-input id="product_name" name="product_name" class="block mt-1 w-full" :value="old('product_name', $p?->product_name)" required />
        <x-input-error :messages="$errors->get('product_name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="category_id" value="Kategori" />
        <select id="category_id" name="category_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
            @foreach ($categories as $c)
                <option value="{{ $c->category_id }}" @selected(old('category_id', $p?->category_id) == $c->category_id)>{{ $c->category_name }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="location_id" value="Lokasi pengambilan" />
        <select id="location_id" name="location_id" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm" required>
            @foreach ($locations as $l)
                <option value="{{ $l->location_id }}" @selected(old('location_id', $p?->location_id) == $l->location_id)>{{ $l->address }}, {{ $l->city }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('location_id')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="description" value="Deskripsi" />
        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $p?->description) }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="photo" value="Foto (jpg atau png, maks 1 MB)" />
        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png" class="block mt-1 w-full" />
        <x-input-error :messages="$errors->get('photo')" class="mt-2" />
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <x-input-label for="normal_price" value="Harga normal (Rp)" />
            <x-text-input id="normal_price" name="normal_price" type="number" step="100" class="block mt-1 w-full" :value="old('normal_price', $p?->normal_price)" required />
            <x-input-error :messages="$errors->get('normal_price')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="discount_price" value="Harga diskon (Rp)" />
            <x-text-input id="discount_price" name="discount_price" type="number" step="100" class="block mt-1 w-full" :value="old('discount_price', $p?->discount_price)" required />
            <x-input-error :messages="$errors->get('discount_price')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="stock" value="Stok" />
            <x-text-input id="stock" name="stock" type="number" min="0" class="block mt-1 w-full" :value="old('stock', $p?->stock)" required />
            <x-input-error :messages="$errors->get('stock')" class="mt-2" />
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="pickup_deadline" value="Batas pengambilan" />
            <x-text-input id="pickup_deadline" name="pickup_deadline" type="datetime-local" class="block mt-1 w-full" :value="old('pickup_deadline', $p?->pickup_deadline?->format('Y-m-d\TH:i'))" required />
            <x-input-error :messages="$errors->get('pickup_deadline')" class="mt-2" />
        </div>
        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                <option value="aktif" @selected(old('status', $p?->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status', $p?->status) === 'nonaktif')>Nonaktif</option>
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>
    </div>
</div>