@extends('layouts.app')
@section('title', 'My basket')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    {{-- Header + Back button --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl md:text-3xl font-bold">🛒 My basket</h1>
        <a href="{{ route('shop.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-gray-300 bg-white hover:bg-gray-100 text-sm font-medium transition">
            ← Back to home
        </a>
    </div>

    @forelse($cart as $id => $item)
        @if($loop->first)
        <div class="grid lg:grid-cols-3 gap-6">
            {{-- ========== Items ========== --}}
            <div class="lg:col-span-2 space-y-3">
        @endif

                <div class="bg-white rounded-xl shadow-sm p-4 flex gap-4 items-center">
                    <img src="{{ !empty($item['image']) ? asset('storage/'.$item['image']) : 'https://placehold.co/120x120?text=No+Image' }}"
                         alt="{{ $item['name'] }}"
                         class="w-20 h-20 md:w-24 md:h-24 object-cover rounded-lg shrink-0">

                    <div class="flex-1 min-w-0">
                        <h2 class="font-semibold truncate">{{ $item['name'] }}</h2>
                        <p class="text-sm text-gray-500">${{ number_format($item['price'], 2) }} each</p>
                        <p class="text-blue-700 font-bold mt-1">
                            ${{ number_format($item['price'] * $item['quantity'], 2) }}
                        </p>
                    </div>

                    <div class="flex flex-col items-end gap-2">
                        {{-- Update quantity --}}
                        <form method="POST" action="{{ route('cart.update', $id) }}" class="flex items-center">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1"
                                   class="w-16 border border-gray-300 rounded-l-lg px-2 py-1.5 text-center focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <button class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1.5 rounded-r-lg">
                                Edit
                            </button>
                        </form>

                        {{-- Remove --}}
                        <form method="POST" action="{{ route('cart.remove', $id) }}"
                              onsubmit="return confirm('Remove this item?')">
                            @csrf @method('DELETE')
                            <button class="text-sm text-red-600 hover:text-red-800 hover:underline">🗑 Delete</button>
                        </form>
                    </div>
                </div>

        @if($loop->last)
            </div>

            {{-- ========== Summary ========== --}}
            <div>
                <div class="bg-white rounded-xl shadow-sm p-5 lg:sticky lg:top-24">
                    <h2 class="font-bold text-lg mb-4">Order summary</h2>

                    <div class="flex justify-between text-gray-600 mb-2">
                        <span>Items</span>
                        <span>{{ collect($cart)->sum('quantity') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600 mb-2">
                        <span>Delivery</span>
                        <span>Free</span>
                    </div>

                    <div class="border-t my-4"></div>

                    <div class="flex justify-between text-xl font-bold mb-5">
                        <span>Total</span>
                        <span class="text-blue-700">${{ number_format($total, 2) }}</span>
                    </div>

                    <a href="{{ route('checkout.create') }}"
                       class="block text-center w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                        Pay →
                    </a>

                    <a href="{{ route('shop.index') }}"
                       class="block text-center w-full mt-3 border border-gray-300 hover:bg-gray-50 py-3 rounded-lg text-sm transition">
                        ← Continue shopping
                    </a>
                </div>
            </div>
        </div>
        @endif

    @empty
        {{-- ========== Empty state ========== --}}
        <div class="bg-white rounded-xl shadow-sm text-center py-16 px-4">
            <div class="text-6xl mb-4">🛒</div>
            <h2 class="text-xl font-semibold mb-2">Your basket is empty</h2>
            <p class="text-gray-500 mb-6">Looks like you haven't added anything yet.</p>
            <a href="{{ route('shop.index') }}"
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-full font-medium transition">
                ← Back to home
            </a>
        </div>
    @endforelse
</div>
@endsection