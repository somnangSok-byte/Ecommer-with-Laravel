@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-bold mb-6">ផ្ទាំងគ្រប់គ្រង</h1>

{{-- Stat cards --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    <div class="bg-white p-4 rounded shadow"><p class="text-gray-500 text-sm">កម្មង់សរុប</p><p class="text-2xl font-bold">{{ $ordersCount }}</p></div>
    <div class="bg-white p-4 rounded shadow"><p class="text-gray-500 text-sm">រង់ចាំ</p><p class="text-2xl font-bold text-yellow-600">{{ $pendingCount }}</p></div>
    <div class="bg-white p-4 rounded shadow"><p class="text-gray-500 text-sm">ផលិតផល</p><p class="text-2xl font-bold">{{ $productsCount }}</p></div>
    <div class="bg-white p-4 rounded shadow"><p class="text-gray-500 text-sm">អតិថិជន</p><p class="text-2xl font-bold">{{ $customersCount }}</p></div>
    <div class="bg-white p-4 rounded shadow"><p class="text-gray-500 text-sm">ចំណូល (រួចរាល់)</p><p class="text-2xl font-bold text-green-600">${{ number_format($revenue, 2) }}</p></div>
</div>

<div class="grid lg:grid-cols-3 gap-6 mb-6">
    {{-- Chart --}}
    <div class="bg-white p-4 rounded shadow lg:col-span-2">
        <h2 class="font-bold mb-4">ចំណូល 7 ថ្ងៃចុងក្រោយ</h2>
        <div class="flex items-end gap-3 h-48">
            @foreach($chart as $c)
                <div class="flex-1 flex flex-col items-center justify-end h-full">
                    <span class="text-xs text-gray-500">${{ number_format($c['value'], 0) }}</span>
                    <div class="w-full bg-blue-500 rounded-t"
                         style="height: {{ max(($c['value'] / $maxValue) * 100, 2) }}%"></div>
                    <span class="text-xs mt-1">{{ $c['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Orders by status --}}
    <div class="bg-white p-4 rounded shadow">
        <h2 class="font-bold mb-4">កម្មង់តាមស្ថានភាព</h2>
        @foreach(['pending' => 'រង់ចាំ', 'processing' => 'កំពុងដំណើរការ', 'completed' => 'រួចរាល់', 'cancelled' => 'បោះបង់'] as $key => $label)
            <div class="flex justify-between py-2 border-b last:border-0">
                <span>{{ $label }}</span>
                <b>{{ $byStatus[$key] ?? 0 }}</b>
            </div>
        @endforeach
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    {{-- Latest orders --}}
    <div class="bg-white rounded shadow">
        <div class="p-4 border-b flex justify-between">
            <h2 class="font-bold">កម្មង់ថ្មីៗ</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-blue-600 text-sm">មើលទាំងអស់</a>
        </div>
        @foreach($latestOrders as $o)
            <a href="{{ route('admin.orders.show', $o) }}" class="flex justify-between p-3 border-b hover:bg-gray-50">
                <span>#{{ $o->id }} — {{ $o->customer_name }}</span>
                <span>${{ number_format($o->total, 2) }} <small class="text-gray-500">({{ $o->status }})</small></span>
            </a>
        @endforeach
    </div>

    {{-- Low stock --}}
    <div class="bg-white rounded shadow">
        <div class="p-4 border-b"><h2 class="font-bold">⚠️ ស្តុកជិតអស់</h2></div>
        @forelse($lowStock as $p)
            <a href="{{ route('admin.products.edit', $p) }}" class="flex justify-between p-3 border-b hover:bg-gray-50">
                <span>{{ $p->name }}</span>
                <span class="{{ $p->stock == 0 ? 'text-red-600' : 'text-yellow-600' }} font-bold">{{ $p->stock }}</span>
            </a>
        @empty
            <p class="p-4 text-gray-500">ស្តុកគ្រប់គ្រាន់ទាំងអស់</p>
        @endforelse
    </div>
</div>
@endsection