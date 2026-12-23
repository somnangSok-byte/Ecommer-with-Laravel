<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">

    {{-- Sidebar --}}
    <aside class="w-60 bg-gray-900 text-gray-200 flex flex-col">
        <div class="p-5 text-xl font-bold text-white border-b border-gray-700">Admin Panel</div>
       @php
    $links = [
        ['admin.dashboard',   'admin.dashboard',    '📊 ផ្ទាំងគ្រប់គ្រង'],
        ['admin.orders.*',    'admin.orders.index', '🧾 កម្មង់'],
        ['admin.products.*',  'admin.products.index','📦 ផលិតផល'],
        ['admin.categories.*','admin.categories.index','🗂️ ប្រភេទ'],
        ['admin.users.*',     'admin.users.index',  '👥 អ្នកប្រើប្រាស់'],
    ];
@endphp
        <nav class="flex-1 p-3 space-y-1">
            @foreach($links as [$pattern, $route, $label])
                <a href="{{ route($route) }}"
                   class="block px-3 py-2 rounded {{ request()->routeIs($pattern) ? 'bg-gray-700 text-white' : 'hover:bg-gray-800' }}">
                    {{ $label }}
                </a>
            @endforeach
            <a href="{{ route('shop.index') }}" target="_blank" class="block px-3 py-2 rounded hover:bg-gray-800">🌐 មើលហាង</a>
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="p-3 border-t border-gray-700">
            @csrf
            <button class="w-full text-left px-3 py-2 rounded hover:bg-gray-800">
                🚪 ចាកចេញ ({{ auth()->user()->name }})
            </button>
        </form>
    </aside>

    {{-- Content --}}
    <main class="flex-1 p-6">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 mb-4 rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-3 mb-4 rounded">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
</div>
</body>
</html>