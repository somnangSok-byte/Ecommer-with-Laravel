@extends('layouts.admin')
@section('title', 'Order #'.$order->id)
@section('content')
@php
    $options = array_merge([$order->status], \App\Models\Order::TRANSITIONS[$order->status]);
    $locked  = empty(\App\Models\Order::TRANSITIONS[$order->status]);
@endphp

<a href="{{ route('admin.orders.index') }}" class="text-blue-600">← ត្រឡប់ក្រោយ</a>
<div class="flex justify-between items-center my-4">
    <h1 class="text-2xl font-bold">
        កម្មង់ #{{ $order->id }}
        <span class="px-2 py-1 rounded text-sm {{ $order->status_color }}">{{ $order->status_label }}</span>
    </h1>
    <a href="{{ route('admin.orders.invoice', $order) }}" target="_blank" class="border px-4 py-2 rounded bg-white">🖨 វិក្កយបត្រ</a>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded shadow p-4">
        @foreach($order->items as $item)
            <div class="flex justify-between border-b py-2">
                <span>{{ $item->product->name ?? '(ផលិតផលត្រូវបានលុប)' }} × {{ $item->quantity }}
                    <small class="text-gray-500">@ ${{ number_format($item->price, 2) }}</small></span>
                <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
            </div>
        @endforeach
        <p class="text-right font-bold text-lg mt-3">សរុប: ${{ number_format($order->total, 2) }}</p>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded shadow p-4">
            <h2 class="font-bold mb-2">អតិថិជន</h2>
            <p>{{ $order->customer_name }}</p>
            <p>{{ $order->phone }}</p>
            <p class="text-gray-600">{{ $order->address }}</p>
            @if($order->user)
                <a href="{{ route('admin.users.show', $order->user) }}" class="text-blue-600 text-sm">មើលគណនី →</a>
            @endif
            <p class="text-sm text-gray-500 mt-2">{{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="bg-white rounded shadow p-4 space-y-3">
            @csrf @method('PATCH')
            <h2 class="font-bold">ប្តូរស្ថានភាព</h2>
            <select name="status" class="border p-2 rounded w-full" @disabled($locked)>
                @foreach($options as $s)
                    <option value="{{ $s }}" @selected($order->status === $s)>{{ \App\Models\Order::LABELS[$s] }}</option>
                @endforeach
            </select>
            <button class="bg-blue-600 text-white w-full py-2 rounded disabled:opacity-50" @disabled($locked)>រក្សាទុក</button>
            <p class="text-xs text-gray-500">
                @if($locked) កម្មង់នេះបានបិទហើយ មិនអាចប្តូរបានទេ។
                @else * ការបោះបង់នឹងប្រគល់ស្តុកវិញដោយស្វ័យប្រវត្តិ។ @endif
            </p>
        </form>
    </div>
</div>
@endsection