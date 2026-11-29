<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MerchantLocation;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['max_price' => ['nullable', 'numeric', 'min:0']]);

        $query = Product::tersedia()->with(['category', 'location.merchant']);

        if ($request->filled('q')) {
            $query->where('product_name', 'like', '%' . $request->input('q') . '%');
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }
        if ($request->filled('city')) {
            $query->whereHas('location', fn($l) => $l->where('city', $request->input('city')));
        }
        if ($request->filled('max_price')) {
            $query->where('discount_price', '<=', $request->input('max_price'));
        }

        return view('catalog.index', [
            'products'   => $query->orderByDesc('product_id')->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('category_name')->get(),
            'cities'     => MerchantLocation::select('city')->distinct()->orderBy('city')->pluck('city'),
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
