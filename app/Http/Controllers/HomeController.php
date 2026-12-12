<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        // Enam produk tersedia terbaru untuk beranda (aturan sama dengan katalog: Product::tersedia()).
        $products = Product::tersedia()
            ->with('location.merchant')
            ->orderByDesc('product_id')
            ->limit(6)
            ->get();

        return view('welcome', compact('products'));
    }
}
