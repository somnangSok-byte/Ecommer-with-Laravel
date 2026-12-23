@extends('layouts.admin')
@section('title', $user->name)
@section('content')
<a href="{{ route('admin.users.index') }}" class="text-blue-600">← ត្រឡប់ក្រោយ</a>
<h1 class="text-2xl font-bold my-4">{{ $user->name }}</h1>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="bg-white rounded shadow p-4 space-y-1">
        <p>📧 {{ $user->email }}</p>
        <p>📞 {{ $user->phone ?? '-' }}</p>
        <p>🔑 {{ $user->role }}</p>
        <p>ចុះឈ្មោះ: {{ $user->created_at->format('d/m/Y') }}</p>
        <a href="{{ route('admin.users.edit', $user) }}" class="inline-block mt-2 text-blue-600">កែប្រែ</a>
    </div>

    <div class="lg:col-span-2 bg-white rounded shadow">
        <h2 class="font-bold p-4 border-b">ប្រវត្តិកម្មង់</h2>
        @forelse($orders as $o)
            <a href="{{ route('admin.orders.show', $o) }}" class="flex justify-between p-3 border-b hover:bg-gray-50">
                <span>#{{ $o->id }} <small class="text-gray-500">{{ $o->created_at->format('d/m/Y') }}</small></span>
                <span>${{ number_format($o->total, 2) }}
                    <span class="px-2 py-1 rounded text-xs {{ $o->status_color }}">{{ $o->status_label }}</span>
                </span>
            </a>
        @empty
            <p class="p-4 text-gray-500">មិនទាន់មានកម្មង់</p>
        @endforelse
        <div class="p-3">{{ $orders->links() }}</div>
    </div>
</div>
@endsection