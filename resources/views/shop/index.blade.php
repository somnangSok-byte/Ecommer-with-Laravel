@extends('layouts.app')
@section('title', 'MyShop - ទំព័រដើម')

@section('content')

{{-- ========== Hero ========== --}}
<section class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
    <div class="max-w-6xl mx-auto px-4 py-12 md:py-16 grid md:grid-cols-2 gap-8 items-center">
        <div>
            <p class="text-blue-200 text-sm mb-2">សូមស្វាគមន៍មកកាន់ MyShop</p>
            <h1 class="text-3xl md:text-4xl font-bold leading-snug mb-4">
                ទិញទំនិញងាយស្រួល<br>ដឹកជញ្ជូនរហ័ស
            </h1>
            <p class="text-blue-100 mb-6">ស្វែងរកផលិតផលគុណភាពល្អ តម្លៃសមរម្យ ហើយកម្មង់បានភ្លាមៗ។</p>
            <a href="#products" class="inline-block bg-white text-blue-700 font-semibold px-6 py-3 rounded-full shadow hover:bg-blue-50">
                ទិញឥឡូវនេះ ↓
            </a>
        </div>
        <div class="hidden md:flex justify-center">
            <img src="{{ asset('images/logo.png') }}" alt="" class="max-h-56 w-auto drop-shadow-xl"
                 onerror="this.outerHTML='<div class=&quot;text-8xl&quot;>🛍️</div>'">
        </div>
    </div>
</section>

{{-- ========== Features ========== --}}
<section class="max-w-6xl mx-auto px-4 -mt-6 relative z-10">
    <div class="bg-white rounded-xl shadow grid grid-cols-3 text-center text-xs sm:text-sm divide-x">
        <div class="p-4">🚚<p class="mt-1 font-medium">ដឹកជញ្ជូនរហ័ស</p></div>
        <div class="p-4">✅<p class="mt-1 font-medium">ទំនិញគុណភាព</p></div>
        <div class="p-4">💬<p class="mt-1 font-medium">គាំទ្រ ២៤/៧</p></div>
    </div>
</section>

<div class="max-w-6xl mx-auto px-4" id="products">

    {{-- ========== Categories ========== --}}
    <div class="flex gap-2 overflow-x-auto py-8">
        <a href="{{ route('shop.index', request()->except('category', 'page')) }}"
           class="whitespace-nowrap px-4 py-2 rounded-full text-sm border
                  {{ ! request('category') ? 'bg-blue-600 text-white border-blue-600' : 'bg-white hover:bg-gray-100' }}">
            ទាំងអស់
        </a>
        @foreach($categories as $c)
            <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $c->slug])) }}"
               class="whitespace-nowrap px-4 py-2 rounded-full text-sm border
                      {{ request('category') === $c->slug ? 'bg-blue-600 text-white border-blue-600' : 'bg-white hover:bg-gray-100' }}">
                {{ $c->name }}
            </a>
        @endforeach
    </div>

    {{-- ========== Title ========== --}}
    <div class="flex justify-between items-end mb-4">
        <h2 class="text-xl font-bold">
            @if(request('q')) លទ្ធផលស្វែងរក៖ "{{ request('q') }}" @else ផលិតផលទាំងអស់ @endif
        </h2>
        <span class="text-sm text-gray-500">{{ $products->total() }} ផលិតផល</span>
    </div>

    {{-- ========== Products ========== --}}
    @if($products->count())
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
        @foreach($products as $p)
            <div class="group bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden flex flex-col">

                <a href="{{ route('shop.show', $p) }}" class="relative block overflow-hidden">
                    <img src="{{ $p->image ? asset('storage/'.$p->image) : 'https://placehold.co/400x300?text=No+Image' }}"
                         alt="{{ $p->name }}"
                         class="w-full h-40 md:h-48 object-cover group-hover:scale-105 transition duration-300">

                    @if($p->stock < 1)
                        <span class="absolute top-2 left-2 bg-gray-800 text-white text-xs px-2 py-1 rounded-full">អស់ស្តុក</span>
                    @elseif($p->stock <= 5)
                        <span class="absolute top-2 left-2 bg-orange-500 text-white text-xs px-2 py-1 rounded-full">សល់ {{ $p->stock }}</span>
                    @endif
                </a>

                <div class="p-3 md:p-4 flex flex-col flex-1">
                    <span class="text-xs text-blue-600">{{ $p->category->name }}</span>
                    <a href="{{ route('shop.show', $p) }}" class="font-semibold line-clamp-2 hover:text-blue-600 mt-1">
                        {{ $p->name }}
                    </a>
                    <p class="text-lg font-bold text-blue-700 mt-2">${{ number_format($p->price, 2) }}</p>

                    <form method="POST" action="{{ route('cart.add', $p) }}" class="mt-auto pt-3">
                        @csrf
                        @if($p->stock > 0)
                            <button class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 rounded-lg transition">
                                🛒 ដាក់ក្នុងកន្ត្រក
                            </button>
                        @else
                            <button disabled class="w-full bg-gray-200 text-gray-500 text-sm py-2 rounded-lg cursor-not-allowed">
                                អស់ស្តុក
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">{{ $products->links() }}</div>

    @else
        <div class="text-center py-16 text-gray-500">
            <div class="text-5xl mb-3">🔍</div>
            <p>រកមិនឃើញផលិតផលទេ</p>
            <a href="{{ route('shop.index') }}" class="text-blue-600 text-sm mt-2 inline-block">មើលផលិតផលទាំងអស់</a>
        </div>
    @endif
</div>
@endsection