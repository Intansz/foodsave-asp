@php $p = $product ?? null; @endphp
<div class="space-y-5">
    <x-ui.field label="Nama produk" name="product_name" :required="true">
        <x-ui.input id="product_name" name="product_name" :value="old('product_name', $p?->product_name)" placeholder="Contoh: Nasi ayam teriyaki"
            required />
    </x-ui.field>

    <x-ui.field label="Kategori" name="category_id" :required="true">
        <x-ui.select id="category_id" name="category_id" required>
            @unless ($p)
                <option value="">Pilih kategori</option>
            @endunless
            @foreach ($categories as $c)
                <option value="{{ $c->category_id }}" @selected(old('category_id', $p?->category_id) == $c->category_id)>{{ $c->category_name }}</option>
            @endforeach
        </x-ui.select>
    </x-ui.field>

    @if ($locations->isEmpty())
        <div role="alert"
            class="rounded-card border border-danger/20 bg-danger-soft px-4 py-3 text-sm font-medium text-danger">Belum
            ada lokasi pengambilan untuk usahamu. Hubungi admin FoodSave.</div>
    @elseif ($locations->count() === 1)
        <input type="hidden" name="location_id" value="{{ $locations->first()->location_id }}">
        @error('location_id')
            <p class="text-sm text-danger">{{ $message }}</p>
        @enderror
    @else
        <x-ui.field label="Lokasi pengambilan" name="location_id" :required="true"
            hint="Alamat ini ditampilkan kepada konsumen setelah memesan.">
            <x-ui.select id="location_id" name="location_id" required>
                @if (!$p)
                    <option value="">Pilih lokasi</option>
                @endif
                @foreach ($locations as $l)
                    <option value="{{ $l->location_id }}" @selected(old('location_id', $p?->location_id) == $l->location_id)>{{ $l->address }},
                        {{ $l->city }}</option>
                @endforeach
            </x-ui.select>
        </x-ui.field>
    @endif

    <x-ui.field label="Deskripsi" name="description">
        <x-ui.textarea id="description" name="description" rows="4"
            placeholder="Jelaskan produk secara singkat">{{ old('description', $p?->description) }}</x-ui.textarea>
    </x-ui.field>

    <x-ui.field label="Gambar produk" name="photo" hint="Format JPG atau PNG, maksimal 1 MB.">
        @if ($p?->photo_url)
            <div class="mb-3 flex items-center gap-3">
                <x-product-photo :product="$p" class="h-20 w-28 shrink-0 rounded-lg" />
                <p class="text-sm text-ink-soft">Gambar saat ini. Pilih file baru untuk menggantinya.</p>
            </div>
        @endif
        <x-ui.file id="photo" name="photo" accept="image/jpeg,image/png" />
    </x-ui.field>

    <div class="grid gap-5 sm:grid-cols-2">
        <x-ui.field label="Harga normal (Rp)" name="normal_price" :required="true">
            <x-ui.input id="normal_price" name="normal_price" type="number" min="0" step="100"
                :value="old('normal_price', $p?->normal_price)" placeholder="25000" required />
        </x-ui.field>
        <x-ui.field label="Harga FoodSave (Rp)" name="discount_price" :required="true">
            <x-ui.input id="discount_price" name="discount_price" type="number" min="0" step="100"
                :value="old('discount_price', $p?->discount_price)" placeholder="10000" required />
        </x-ui.field>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <x-ui.field label="Stok" name="stock" :required="true">
            <x-ui.input id="stock" name="stock" type="number" min="0" :value="old('stock', $p?->stock)" placeholder="0"
                required />
        </x-ui.field>
        <x-ui.field label="Batas pengambilan" name="pickup_deadline" :required="true"
            hint="Setelah lewat batas ini, produk tidak tampil di katalog.">
            <x-ui.input id="pickup_deadline" name="pickup_deadline" type="datetime-local" :value="old('pickup_deadline', $p?->pickup_deadline?->format('Y-m-d\TH:i'))" required />
        </x-ui.field>
    </div>

    <x-ui.field label="Status" name="status">
        <x-ui.select id="status" name="status">
            <option value="aktif" @selected(old('status', $p?->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $p?->status) === 'nonaktif')>Nonaktif</option>
        </x-ui.select>
    </x-ui.field>
</div>
