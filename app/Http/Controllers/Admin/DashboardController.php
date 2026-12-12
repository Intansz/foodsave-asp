<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Order;
use App\Models\Product;
use App\Models\ServiceFee;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'mitra_total'     => Merchant::count(),
            'mitra_menunggu'  => Merchant::where('verification_status', 'menunggu')->count(),
            'produk_tersedia' => Product::tersedia()->count(),
            'pesanan_total'   => Order::count(),
            'fee_belum'       => (float) ServiceFee::where('fee_status', 'belum_diselesaikan')->sum('fee_amount'),
        ];

        // Mitra yang menunggu verifikasi ditampilkan paling atas, lalu yang terbaru.
        $mitra = Merchant::with(['user', 'locations'])
            ->orderByRaw("verification_status = 'menunggu' desc")
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'mitra'));
    }
}
