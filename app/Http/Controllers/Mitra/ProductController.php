<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Category;
use App\Models\Merchant;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Mitra yang login; hanya mitra terverifikasi boleh mengelola produk.
    private function merchant(): Merchant
    {
        $merchant = auth()->user()->merchant;
        abort_unless($merchant && $merchant->verification_status === 'terverifikasi', 403,
            'Akun mitra belum terverifikasi admin.');
        return $merchant;
    }

    // Produk hanya dicari lewat lokasi milik mitra ini: produk mitra lain menghasilkan 404.
    private function ownProduct(Merchant $merchant, string $id): Product
    {
        return $merchant->products()->where('products.product_id', $id)->firstOrFail();
    }

    public function index()
    {
        $products = $this->merchant()->products()
            ->with(['category', 'location'])
            ->orderByDesc('products.product_id')
            ->paginate(10);

        return view('mitra.products.index', compact('products'));
    }

    public function create()
    {
        return view('mitra.products.create', [
            'categories' => Category::orderBy('category_name')->get(),
            'locations'  => $this->merchant()->locations,
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $merchant = $this->merchant();
        $data = $request->validated();

        // Lokasi harus milik mitra ini, bukan sekadar ada di tabel.
        abort_unless($merchant->locations()->whereKey($data['location_id'])->exists(), 403);

        if ($request->hasFile('photo')) {
            $data['photo_url'] = $request->file('photo')->store('products', 'public');
        }
        unset($data['photo']);

        Product::create($data);

        return redirect()->route('mitra.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(string $product)
    {
        $merchant = $this->merchant();

        return view('mitra.products.edit', [
            'product'    => $this->ownProduct($merchant, $product),
            'categories' => Category::orderBy('category_name')->get(),
            'locations'  => $merchant->locations,
        ]);
    }

    public function update(StoreProductRequest $request, string $product)
    {
        $merchant = $this->merchant();
        $item = $this->ownProduct($merchant, $product);
        $data = $request->validated();

        abort_unless($merchant->locations()->whereKey($data['location_id'])->exists(), 403);

        if ($request->hasFile('photo')) {
            if ($item->photo_url) {
                Storage::disk('public')->delete($item->photo_url);
            }
            $data['photo_url'] = $request->file('photo')->store('products', 'public');
        }
        unset($data['photo']);

        $item->update($data);

        return redirect()->route('mitra.products.index')->with('success', 'Produk diperbarui.');
    }

    // "Hapus" = nonaktifkan, supaya riwayat order_items tetap utuh (FK restrict).
    public function destroy(string $product)
    {
        $merchant = $this->merchant();
        $this->ownProduct($merchant, $product)->update(['status' => 'nonaktif']);

        return back()->with('success', 'Produk dinonaktifkan.');
    }
}