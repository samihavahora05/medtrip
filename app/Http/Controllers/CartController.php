<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicine;

class CartController extends Controller
{
    public function show()
    {
        return view('cart.show');
    }

    public function add($id)
    {
        $medicine = Medicine::findOrFail($id);
        $cart = session()->get('cart', []);

        $currentQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        if ($currentQty + 1 > $medicine->stock) {
            return back()->with('error', 'Not enough stock available for '.$medicine->name.'.');
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $medicine->name,
                'price' => $medicine->price,
                'quantity' => 1,
            ];
        }
        session()->put('cart', $cart);
        return back()->with('success', 'Medicine added to cart.');
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return back()->with('success', 'Item removed from cart.');
    }
}