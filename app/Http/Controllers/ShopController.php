<?php

namespace App\Http\Controllers;

use App\Models\{Category, Product};
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::active()
            ->with('category')
            ->when($request->category, fn ($q, $slug) =>
                $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($request->q, fn ($q, $term) =>
                $q->where('name', 'like', "%{$term}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('shop.index', [
            'products'   => $products,
            'categories' => Category::all(),
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $related = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)->get();

        return view('shop.show', compact('product', 'related'));
    }
}