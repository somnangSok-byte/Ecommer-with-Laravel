@extends('layouts.app')
@section('content')
<div class="grid md:grid-cols-2 gap-8 bg-white p-6 rounded shadow">
    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://placehold.co/500x400' }}" class="rounded w-full">
    <div>
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
        <p class="text-gray-500">{{ $product->category->name }}</p>
        <p class="text-3xl text-blue-600 my-3">${{ number_format($product->price, 2) }}</p>
        <p>{{ $product->description }}</p>
        <p class="my-2">ស្តុក: {{ $product->stock }}</p>
        @if($product->stock > 0)
        <form method="POST" action="{{ route('cart.add', $product) }}" class="flex gap-2">@csrf
            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="border p-2 w-20 rounded">
            <button class="bg-blue-600 text-white px-6 rounded">ដាក់ក្នុងកន្ត្រក</button>
        </form>
        @else
            <span class="text-red-600">អស់ស្តុក</span>
        @endif
    </div>
</div>
@endsection