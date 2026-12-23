@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">អ្នកប្រើប្រាស់</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ បន្ថែមថ្មី</a>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="ឈ្មោះ / អ៊ីមែល / ទូរស័ព្ទ" class="border p-2 rounded flex-1">
    <select name="role" class="border p-2 rounded" onchange="this.form.submit()">
        <option value="">គ្រប់តួនាទី</option>
        <option value="customer" @selected(request('role') === 'customer')>Customer</option>
        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
    </select>
    <button class="bg-gray-900 text-white px-4 rounded">ស្វែងរក</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-sm text-gray-600">
            <tr><th class="p-3">ឈ្មោះ</th><th>អ៊ីមែល</th><th>តួនាទី</th><th>កម្មង់</th><th>ចំណាយសរុប</th><th>ស្ថានភាព</th><th></th></tr>
        </thead>
        <tbody>
        @forelse($users as $u)
            <tr class="border-t">
                <td class="p-3 font-semibold">
                    <a href="{{ route('admin.users.show', $u) }}" class="hover:underline">{{ $u->name }}</a>
                    <div class="text-xs text-gray-500">{{ $u->phone }}</div>
                </td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="px-2 py-1 rounded text-xs {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $u->role }}
                    </span>
                </td>
                <td>{{ $u->orders_count }}</td>
                <td>${{ number_format($u->spent ?? 0, 2) }}</td>
                <td>
                    <span class="px-2 py-1 rounded text-xs {{ $u->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $u->is_active ? 'Active' : 'ផ្អាក' }}
                    </span>
                </td>
                <td class="whitespace-nowrap">
                    <a href="{{ route('admin.users.edit', $u) }}" class="text-blue-600 mr-2">កែ</a>
                    @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="inline">
                            @csrf @method('PATCH')
                            <button class="text-yellow-600 mr-2">{{ $u->is_active ? 'ផ្អាក' : 'បើក' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline"
                              onsubmit="return confirm('លុបអ្នកប្រើនេះ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">លុប</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-gray-500">មិនមានទិន្នន័យ</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">អ្នកប្រើប្រាស់</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ បន្ថែមថ្មី</a>
</div>

<form method="GET" class="flex gap-2 mb-4">
    <input name="q" value="{{ request('q') }}" placeholder="ឈ្មោះ / អ៊ីមែល / ទូរស័ព្ទ" class="border p-2 rounded flex-1">
    <select name="role" class="border p-2 rounded" onchange="this.form.submit()">
        <option value="">គ្រប់តួនាទី</option>
        <option value="customer" @selected(request('role') === 'customer')>Customer</option>
        <option value="admin" @selected(request('role') === 'admin')>Admin</option>
    </select>
    <button class="bg-gray-900 text-white px-4 rounded">ស្វែងរក</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left">
        <thead class="bg-gray-50 text-sm text-gray-600">
            <tr>
                <th class="p-3">ឈ្មោះ</th><th>អ៊ីមែល</th><th>តួនាទី</th><th>កម្មង់</th>
                <th>ចំណាយសរុប</th><th>ស្ថានភាព</th><th></th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $u)
            <tr class="border-t">
                <td class="p-3 font-semibold">
                    <a href="{{ route('admin.users.show', $u) }}" class="hover:underline">{{ $u->name }}</a>
                    <div class="text-xs text-gray-500">{{ $u->phone }}</div>
                </td>
                <td>{{ $u->email }}</td>
                <td>
                    <span class="px-2 py-1 rounded text-xs {{ $u->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $u->role }}
                    </span>
                </td>
                <td>{{ $u->orders_count }}</td>
                <td>${{ number_format($u->spent ?? 0, 2) }}</td>
                <td>
                    <span class="px-2 py-1 rounded text-xs {{ $u->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $u->is_active ? 'Active' : 'ផ្អាក' }}
                    </span>
                </td>
                <td class="whitespace-nowrap">
                    <a href="{{ route('admin.users.edit', $u) }}" class="text-blue-600 mr-2">កែ</a>
                    @if($u->id !== auth()->id())
                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="inline">
                            @csrf @method('PATCH')
                            <button class="text-yellow-600 mr-2">{{ $u->is_active ? 'ផ្អាក' : 'បើក' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" class="inline"
                              onsubmit="return confirm('លុបអ្នកប្រើនេះ?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">លុប</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="p-6 text-center text-gray-500">មិនមានទិន្នន័យ</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection