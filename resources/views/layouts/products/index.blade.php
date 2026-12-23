@extends('layouts.admin')
@section('title', 'Products')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">ផលិតផល</h1>
    <a href="{{ route('admin.products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ បន្ថែមថ្មី</a>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="ស្វែងរកឈ្មោះ..." class="border p-2 rounded flex-1">
    <select name="category" class="border p-2 rounded" onchange="this.form.submit()">
        <option value="">គ្រប់ប្រភេទ</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
    <button class="bg-gray-900 text-white px-4 rounded">ស្វែងរក</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-sm text-gray-600">
            <tr><th class="p-3">រូប</th><th>ឈ្មោះ</th><th>ប្រភេទ</th><th>តម្លៃ</th><th>ស្តុក</th><th>ស្ថានភាព</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($products as $p)
            <tr class="border-t">
                <td class="p-3">
                    <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placehold.co/60x60' }}"
                         class="w-14 h-14 object-cover rounded">
                </td>
                <td class="font-semibold">{{ $p->name }}</td>
                <td>{{ $p->category->name }}</td>
                <td>${{ number_format($p->price, 2) }}</td>
                <td class="{{ $p->stock <= 5 ? 'text-red-600 font-bold' : '' }}">{{ $p->stock }}</td>
                <td>
                    <span class="px-2 py-1 rounded text-xs {{ $p->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                        {{ $p->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </td>
                <td class="whitespace-nowrap">
                    <a href="{{ route('admin.products.edit', $p) }}" class="text-blue-600 mr-3">កែ</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="inline"
                          onsubmit="return confirm('លុបផលិតផលនេះ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">លុប</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-gray-500">មិនទាន់មានផលិតផល</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection