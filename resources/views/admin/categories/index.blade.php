@extends('layouts.admin')
@section('title', 'Categories')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">ប្រភេទផលិតផល</h1>
    <a href="{{ route('admin.categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ បន្ថែមថ្មី</a>
</div>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-sm text-gray-600">
            <tr><th class="p-3">#</th><th>ឈ្មោះ</th><th>Slug</th><th>ចំនួនផលិតផល</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($categories as $c)
            <tr class="border-t">
                <td class="p-3">{{ $c->id }}</td>
                <td class="font-semibold">{{ $c->name }}</td>
                <td class="text-gray-500">{{ $c->slug }}</td>
                <td>{{ $c->products_count }}</td>
                <td class="whitespace-nowrap">
                    <a href="{{ route('admin.categories.edit', $c) }}" class="text-blue-600 mr-3">កែ</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="inline"
                          onsubmit="return confirm('លុបប្រភេទនេះ?')">
                        @csrf @method('DELETE')
                        <button class="text-red-600">លុប</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="p-6 text-center text-gray-500">មិនទាន់មានប្រភេទ</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection