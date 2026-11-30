<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MerchantLocation;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        // Catatan 2: harga maks harus >= harga min (hanya dicek bila keduanya diisi).
        $rules = [
            'min_price' => ['nullable', 'numeric', 'min:0'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
        ];
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $rules['max_price'][] = 'gte:min_price';
        }
        $request->validate($rules, [
            'max_price.gte' => 'Harga maksimal harus lebih besar atau sama dengan harga minimum.',
        ]);

        $query = Product::tersedia()->with(['category', 'location.merchant']);

        if ($request->filled('q')) {
            $query->where('product_name', 'like', '%' . $request->input('q') . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }
        if ($request->filled('city') || $request->filled('province')) {
            $query->whereHas('location', function ($l) use ($request) {
                if ($request->filled('city')) {
                    $l->where('city', $request->input('city'));
                }
                if ($request->filled('province')) {
                    $l->where('province', $request->input('province'));
                }
            });
        }
        if ($request->filled('min_price')) {
            $query->where('discount_price', '>=', $request->input('min_price'));
        }
        if ($request->filled('max_price')) {
            $query->where('discount_price', '<=', $request->input('max_price'));
        }

        // Catatan 1: dropdown wilayah hanya dari lokasi mitra terverifikasi dan akunnya aktif.
        $wilayah = MerchantLocation::whereHas('merchant', function ($m) {
            $m->where('verification_status', 'terverifikasi')
                ->whereHas('user', fn($u) => $u->where('status', 'aktif'));
        });

        return view('catalog.index', [
            'products'   => $query->orderByDesc('product_id')->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('category_name')->get(),
            'cities'     => (clone $wilayah)->select('city')->distinct()->orderBy('city')->pluck('city'),
            'provinces'  => (clone $wilayah)->select('province')->distinct()->orderBy('province')->pluck('province'),
        ]);
    }

    public function show(Product $product)
    {
        // Produk yang sudah habis, nonaktif, atau lewat batas ambil tidak boleh dibuka.
        abort_unless(Product::tersedia()->whereKey($product->getKey())->exists(), 404);

        $product->load(['category', 'location.merchant']);

        return view('catalog.show', compact('product'));
    }
}
