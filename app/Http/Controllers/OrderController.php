<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders;
        return view('orders.index', compact('orders'));
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        $total = array_sum(array_map(function ($item) {
            return $item['price'] * $item['quantity'];
        }, $cart));

        $order = auth()->user()->orders()->create([
            'items' => json_encode($cart),
            'total' => $total,
            'payment_status' => 'pending',
        ]);

        session()->forget('cart');
        return redirect()->route('payment.show', $order->id);
    }
}