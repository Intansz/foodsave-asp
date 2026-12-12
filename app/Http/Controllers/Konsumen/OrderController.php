<?php

namespace App\Http\Controllers\Konsumen;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    public function store(Request $request, Product $product)
    {
        $request->validate(['quantity' => ['required', 'integer', 'min:1']]);

        $order = $this->orders->create($request->user(), $product->product_id, (int) $request->quantity);

        return redirect()->route('konsumen.orders.show', $order)
            ->with('success', 'Pesanan dibuat. Bayar langsung ke mitra saat mengambil makanan.');
    }

    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->user_id)
            ->with(['merchant', 'items.product.location'])
            ->orderByDesc('order_id')
            ->get();

        return view('konsumen.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {
        abort_unless((int) $order->user_id === (int) $request->user()->user_id, 403);

        $order->load(['items.product.location', 'merchant']);

        return view('konsumen.orders.show', compact('order'));
    }
}
