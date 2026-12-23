@extends('layouts.app')
@section('content')
<h1 class="text-2xl font-bold mb-4">កម្មង់របស់ខ្ញុំ</h1>

@forelse($orders as $o)
    <a href="{{ route('orders.show', $o) }}" class="flex justify-between items-center bg-white p-4 mb-2 rounded shadow">
        <span>
            #{{ $o->id }}
            <span class="text-gray-500 text-sm">{{ $o->created_at->format('d/m/Y') }}</span>
        </span>
        <span>
            ${{ number_format($o->total, 2) }}
            <span class="px-2 py-1 rounded text-xs {{ $o->status_color }}">{{ $o->status_label }}</span>
        </span>
    </a>
@empty
    <p class="text-gray-500">
        អ្នកមិនទាន់មានកម្មង់ទេ។
        <a href="{{ route('shop.index') }}" class="text-blue-600">ទិញឥឡូវ</a>
    </p>
@endforelse

<div class="mt-4">{{ $orders->links() }}</div>
@endsection