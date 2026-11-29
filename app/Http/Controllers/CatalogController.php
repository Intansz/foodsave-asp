<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CatalogController extends Controller
{
    public function index()
    {
        $products = Product::tersedia()
            ->with(['category', 'location.merchant'])
            ->orderByDesc('product_id')
            ->paginate(12);

        return view('catalog.index', compact('products'));
    }

    public function show(Product $product)
    {
        // Produk yang sudah habis, nonaktif, atau lewat batas ambil tidak boleh dibuka.
        abort_unless(Product::tersedia()->whereKey($product->getKey())->exists(), 404);

        $product->load(['category', 'location.merchant']);

        return view('catalog.show', compact('product'));
    }
}
