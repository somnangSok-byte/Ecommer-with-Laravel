@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl md:text-3xl font-bold">📦 Checkout</h1>
        <a href="{{ route('cart.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-full border border-gray-300 bg-white hover:bg-gray-100 text-sm font-medium transition">
            ← Back to basket
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- ========== Shipping form ========== --}}
        <form method="POST" action="{{ route('checkout.store') }}"
              class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6 space-y-4">
            @csrf
            <h2 class="font-bold text-lg">Shipping information</h2>

            <div>
                <label class="block text-sm font-medium mb-1">Full name</label>
                <input name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}"
                       placeholder="ឈ្មោះពេញ"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('customer_name') border-red-500 @enderror">
                @error('customer_name')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Phone number</label>
                <input name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                       placeholder="012 345 678"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('phone') border-red-500 @enderror">
                @error('phone')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Delivery address</label>
                <textarea name="address" rows="4"
                          placeholder="ផ្ទះលេខ, ផ្លូវ, សង្កាត់, ខណ្ឌ, ខេត្ត/រាជធានី"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-400 @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                @error('address')<p class="text-red-600 text-sm mt-1">{{ $message }}</p>@enderror
            </div>

            <button class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg transition">
                ✅ Confirm order — ${{ number_format($total, 2) }}
            </button>
        </form>

        {{-- ========== Order summary ========== --}}
        <div>
            <div class="bg-white rounded-xl shadow-sm p-5 lg:sticky lg:top-24">
                <h2 class="font-bold text-lg mb-4">Order summary</h2>

                <div class="space-y-3 mb-4">
                    @foreach($cart as $item)
                        <div class="flex gap-3 items-center">
                            <img src="{{ !empty($item['image']) ? asset('storage/'.$item['image']) : 'https://placehold.co/80x80' }}"
                                 class="w-14 h-14 object-cover rounded-lg">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium truncate">{{ $item['name'] }}</p>
                                <p class="text-xs text-gray-500">× {{ $item['quantity'] }}</p>
                            </div>
                            <span class="text-sm font-semibold">
                                ${{ number_format($item['price'] * $item['quantity'], 2) }}
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="border-t pt-3 flex justify-between text-gray-600 text-sm mb-1">
                    <span>Shipping</span><span>Free</span>
                </div>
                <div class="flex justify-between text-xl font-bold mt-2">
                    <span>Total</span>
                    <span class="text-blue-700">${{ number_format($total, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection