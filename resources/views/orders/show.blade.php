@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-2">
    កម្មង់ #{{ $order->id }}
    <span class="px-2 py-1 rounded text-sm {{ $order->status_color }}">{{ $order->status_label }}</span>
</h1>

<div class="bg-white p-4 rounded shadow">
    @foreach($order->items as $item)
        <div class="flex justify-between border-b py-2">
            <span>{{ $item->product->name ?? '(ផលិតផលត្រូវបានលុប)' }} × {{ $item->quantity }}</span>
            <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
        </div>
    @endforeach
    <p class="text-right font-bold mt-3">សរុប: ${{ number_format($order->total, 2) }}</p>
</div>

<div class="bg-white p-4 rounded shadow mt-4">
    <p class="font-semibold">ដឹកជញ្ជូនទៅ</p>
    <p>{{ $order->customer_name }} — {{ $order->phone }}</p>
    <p class="text-gray-600">{{ $order->address }}</p>
</div>

@if($order->status === 'pending')
    <form method="POST" action="{{ route('orders.cancel', $order) }}" class="mt-4"
          onsubmit="return confirm('បោះបង់កម្មង់នេះ?')">
        @csrf
        @method('PATCH')
        <button class="text-red-600 border border-red-600 px-4 py-2 rounded">បោះបង់កម្មង់</button>
    </form>
@endif
@endsection