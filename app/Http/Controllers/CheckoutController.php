<?php

namespace App\Http\Controllers;

use App\Models\{Order, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function create()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'កន្ត្រកទទេ');
        }

        $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);

        return view('checkout.create', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'address'       => 'required|string',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('shop.index')->with('error', 'កន្ត្រកទទេ');
        }

        try {
            $order = DB::transaction(function () use ($data, $cart) {
                $total = 0;

                $order = Order::create([
                    ...$data,
                    'user_id' => auth()->id(),
                    'total'   => 0,
                ]);

                foreach ($cart as $productId => $item) {
                    $product = Product::lockForUpdate()->find($productId);

                    if (! $product || ! $product->is_active) {
                        throw new \RuntimeException("ផលិតផល {$item['name']} លែងមានលក់");
                    }
                    if ($product->stock < $item['quantity']) {
                        throw new \RuntimeException("ស្តុក {$product->name} មិនគ្រប់គ្រាន់ (នៅសល់ {$product->stock})");
                    }

                    $order->items()->create([
                        'product_id' => $product->id,
                        'quantity'   => $item['quantity'],
                        'price'      => $product->price,
                    ]);

                    $product->decrement('stock', $item['quantity']);
                    $total += $product->price * $item['quantity'];
                }

                $order->update(['total' => $total]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('cart.index')->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'កម្មង់ជោគជ័យ!');
    }

    public function myOrders()
    {
        $orders = auth()->user()->orders()->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function showOrder(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);
        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function cancelOrder(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== 'pending' || ! $order->changeStatus('cancelled')) {
            return back()->with('error', 'មិនអាចបោះបង់កម្មង់នេះបានទេ (កំពុងដំណើរការរួចហើយ)');
        }

        return back()->with('success', 'បានបោះបង់កម្មង់');
    }
}