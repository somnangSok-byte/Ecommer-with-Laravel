@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">កម្មង់ទាំងអស់</h1>
    <a href="{{ route('admin.orders.export', request()->query()) }}" class="bg-green-600 text-white px-4 py-2 rounded">
        ⬇ Export CSV
    </a>
</div>

<form method="GET" class="grid md:grid-cols-5 gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="ឈ្មោះ / ទូរស័ព្ទ / លេខកម្មង់" class="border p-2 rounded md:col-span-2">
    <select name="status" class="border p-2 rounded">
        <option value="">គ្រប់ស្ថានភាព</option>
        @foreach($statuses as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ \App\Models\Order::LABELS[$s] }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="border p-2 rounded" title="ចាប់ពី">
    <input type="date" name="to" value="{{ request('to') }}" class="border p-2 rounded" title="ដល់">
    <button class="bg-gray-900 text-white px-4 py-2 rounded md:col-span-5">ស្វែងរក</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-sm text-gray-600">
            <tr>
                <th class="p-3">#</th><th>អតិថិជន</th><th>ទូរស័ព្ទ</th><th>សរុប</th>
                <th>ស្ថានភាព</th><th>កាលបរិច្ឆេទ</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($orders as $o)
            <tr class="border-t">
                <td class="p-3">#{{ $o->id }}</td>
                <td>{{ $o->customer_name }}</td>
                <td>{{ $o->phone }}</td>
                <td>${{ number_format($o->total, 2) }}</td>
                <td><span class="px-2 py-1 rounded text-xs {{ $o->status_color }}">{{ $o->status_label }}</span></td>
                <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                <td class="whitespace-nowrap">
                    <a href="{{ route('admin.orders.show', $o) }}" class="text-blue-600 mr-2">មើល</a>
                    <a href="{{ route('admin.orders.invoice', $o) }}" target="_blank" class="text-gray-600">🖨</a>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-gray-500">មិនមានកម្មង់</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection