<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = session('cart', []);
        $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'ផលិតផលនេះអស់ស្តុក');
        }

        $qty  = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);

        $current = $cart[$product->id]['quantity'] ?? 0;
        $newQty  = min($current + $qty, $product->stock);

        $cart[$product->id] = [
            'name'     => $product->name,
            'price'    => $product->price,
            'image'    => $product->image,
            'quantity' => $newQty,
        ];

        session(['cart' => $cart]);

        return back()->with('success', 'បានបន្ថែមទៅកន្ត្រក');
    }

    public function update(Request $request, Product $product)
    {
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] =
                max(1, min((int) $request->quantity, max($product->stock, 1)));
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'បានលុបចេញពីកន្ត្រក');
    }
}