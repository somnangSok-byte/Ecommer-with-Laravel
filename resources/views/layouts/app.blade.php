<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'MyShop')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Noto Sans Khmer', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

{{-- ========== Navbar ========== --}}
<header class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between gap-4">

        {{-- Logo --}}
        <a href="{{ route('shop.index') }}" class="flex items-center gap-2 shrink-0">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-10 w-auto"
                 onerror="this.style.display='none'; document.getElementById('logo-text').classList.remove('hidden');">
            <span id="logo-text" class="hidden text-xl font-bold text-blue-600">MyShop</span>
        </a>

        {{-- Search (desktop) --}}
        <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex flex-1 max-w-md">
            <input name="q" value="{{ request('q') }}" placeholder="ស្វែងរកផលិតផល..."
                   class="w-full border border-gray-200 rounded-l-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 rounded-r-full text-sm">ស្វែងរក</button>
        </form>

        {{-- Menu --}}
        <nav class="flex items-center gap-3 text-sm">
            <a href="{{ route('cart.index') }}" class="relative px-3 py-2 rounded-full hover:bg-gray-100">
                🛒
                @php $cartCount = count(session('cart', [])); @endphp
                @if($cartCount)
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 min-w-5 px-1 flex items-center justify-center">{{ $cartCount }}</span>
                @endif
            </a>

            @auth
                <a href="{{ route('orders.mine') }}" class="hidden sm:block px-3 py-2 rounded-full hover:bg-gray-100">កម្មង់របស់ខ្ញុំ</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="px-4 py-2 rounded-full border border-red-200 text-red-600 hover:bg-red-50">ចាកចេញ</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="px-3 py-2 rounded-full hover:bg-gray-100">ចូល</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-full bg-blue-600 text-white hover:bg-blue-700">ចុះឈ្មោះ</a>
            @endauth
        </nav>
    </div>

    {{-- Search (mobile) --}}
    <form action="{{ route('shop.index') }}" method="GET" class="md:hidden px-4 pb-3 flex">
        <input name="q" value="{{ request('q') }}" placeholder="ស្វែងរកផលិតផល..."
               class="w-full border border-gray-200 rounded-l-full px-4 py-2 text-sm">
        <button class="bg-blue-600 text-white px-4 rounded-r-full text-sm">🔍</button>
    </form>
</header>

{{-- ========== Flash messages ========== --}}
<div class="max-w-6xl mx-auto w-full px-4 mt-4">
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">{{ session('error') }}</div>
    @endif
</div>

{{-- ========== Content ========== --}}
<main class="flex-1">
    @yield('content')
</main>

{{-- ========== Footer ========== --}}
<footer class="bg-gray-900 text-gray-300 mt-12">
    <div class="max-w-6xl mx-auto px-4 py-8 grid md:grid-cols-3 gap-6 text-sm">
        <div>
            <div class="flex items-center gap-2 mb-3">
                <img src="{{ asset('images/logo.png') }}" alt="" class="h-8 w-auto bg-white rounded p-1"
                     onerror="this.style.display='none'">
                <span class="text-white font-bold text-lg">MyShop</span>
            </div>
            <p class="text-gray-400">ហាងលក់ទំនិញអនឡាញ ទំនិញគុណភាព តម្លៃសមរម្យ។</p>
        </div>
        <div>
            <h3 class="text-white font-semibold mb-3">តំណរភ្ជាប់</h3>
            <ul class="space-y-2">
                <li><a href="{{ route('shop.index') }}" class="hover:text-white">ទំព័រដើម</a></li>
                <li><a href="{{ route('cart.index') }}" class="hover:text-white">កន្ត្រក</a></li>
                @auth <li><a href="{{ route('orders.mine') }}" class="hover:text-white">កម្មង់របស់ខ្ញុំ</a></li> @endauth
            </ul>
        </div>
        <div>
            <h3 class="text-white font-semibold mb-3">ទំនាក់ទំនង</h3>
            <ul class="space-y-2 text-gray-400">
                <li>📞 012 345 678</li>
                <li>✉️ info@myshop.com</li>
                <li>📍 ភ្នំពេញ, កម្ពុជា</li>
            </ul>
        </div>
    </div>
    <div class="border-t border-gray-800 text-center text-xs text-gray-500 py-4">
        © {{ date('Y') }} MyShop. រក្សាសិទ្ធិគ្រប់យ៉ាង។
    </div>
</footer>

</body>
</html>