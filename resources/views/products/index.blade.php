@extends('layouts.app')

@section('title', 'Semua Produk')
@section('meta_description', 'Temukan ribuan produk premium di Aquamerce')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- ── Breadcrumb ── --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ url('/') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-700 font-medium">
            {{ $activeCategory ? $activeCategory->name : 'Semua Produk' }}
        </span>
    </nav>

    <div class="flex gap-6 items-start">

        {{-- ═══════════════ SIDEBAR FILTER ═══════════════ --}}
        <aside class="w-56 flex-shrink-0 hidden lg:block space-y-4 sticky top-20">

            {{-- Card: Kategori --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-gray-900 text-sm">Kategori</h3>
                    @if(request('category'))
                        <a href="{{ route('products.index', request()->except('category', 'page')) }}"
                           class="text-xs text-emerald-600 font-medium hover:underline">Reset</a>
                    @endif
                </div>
                <div class="space-y-0.5">
                    {{-- Semua --}}
                    <a href="{{ route('products.index', request()->except('category', 'page')) }}"
                       class="flex items-center justify-between py-2.5 px-3 rounded-xl transition-colors
                              {{ !request('category') ? 'bg-emerald-50 text-emerald-800 font-semibold' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span class="text-sm">Semua Produk</span>
                        <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">
                            {{ $categories->sum('products_count') }}
                        </span>
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                           class="flex items-center justify-between py-2.5 px-3 rounded-xl transition-colors
                                  {{ request('category') === $cat->slug
                                     ? 'bg-emerald-50 text-emerald-800 font-semibold'
                                     : 'text-gray-600 hover:bg-gray-50' }}">
                            <span class="text-sm">{{ $cat->name }}</span>
                            <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">
                                {{ $cat->products_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Card: Harga --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5">
                <h3 class="font-bold text-gray-900 text-sm mb-4">Rentang Harga</h3>
                <form method="GET" action="{{ route('products.index') }}">
                    @foreach(request()->except(['min_price', 'max_price', 'page']) as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach
                    <div class="space-y-2.5">
                        <div>
                            <label class="text-xs font-medium text-gray-500 mb-1 block">Minimum</label>
                            <div class="flex items-stretch border border-gray-200 rounded-xl overflow-hidden focus-within:border-emerald-400 transition-colors">
                                <span class="bg-gray-50 text-gray-400 text-xs px-2.5 flex items-center border-r border-gray-200">Rp</span>
                                <input type="number" name="min_price" value="{{ request('min_price') }}"
                                       placeholder="0" min="0"
                                       class="flex-1 px-2.5 py-2 text-sm text-gray-700 outline-none bg-white">
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-medium text-gray-500 mb-1 block">Maksimum</label>
                            <div class="flex items-stretch border border-gray-200 rounded-xl overflow-hidden focus-within:border-emerald-400 transition-colors">
                                <span class="bg-gray-50 text-gray-400 text-xs px-2.5 flex items-center border-r border-gray-200">Rp</span>
                                <input type="number" name="max_price" value="{{ request('max_price') }}"
                                       placeholder="5.000.000" min="0"
                                       class="flex-1 px-2.5 py-2 text-sm text-gray-700 outline-none bg-white">
                            </div>
                        </div>
                    </div>
                    <button type="submit"
                            class="w-full mt-3 bg-emerald-700 text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-emerald-800 transition-colors">
                        Terapkan
                    </button>
                </form>
            </div>

            {{-- Card: Filter Cepat --}}
            <div class="bg-white border border-gray-200 rounded-2xl p-5">
                <h3 class="font-bold text-gray-900 text-sm mb-4">Filter Cepat</h3>
                <div class="space-y-3">
                    @php
                        $filters = [
                            ['key' => 'on_sale',  'label' => ' Ada Diskon'],
                            ['key' => 'featured', 'label' => ' Produk Unggulan'],
                            ['key' => 'in_stock', 'label' => ' Stok Tersedia'],
                        ];
                    @endphp
                    @foreach($filters as $filter)
                        @php
                            $isActive = request()->boolean($filter['key']);
                            $newParams = $isActive
                                ? request()->except([$filter['key'], 'page'])
                                : array_merge(request()->all(), [$filter['key'] => '1']);
                        @endphp
                        <a href="{{ route('products.index', $newParams) }}"
                           class="flex items-center gap-3 cursor-pointer py-1">
                            <div class="w-4 h-4 border-2 rounded flex items-center justify-center flex-shrink-0 transition-all
                                        {{ $isActive ? 'bg-emerald-600 border-emerald-600' : 'border-gray-300' }}">
                                @if($isActive)
                                    <svg class="w-2.5 h-2.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @endif
                            </div>
                            <span class="text-sm text-gray-700">{{ $filter['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

        </aside>

        {{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
        <div class="flex-1 min-w-0">

            {{-- Sort Bar --}}
            <div class="bg-white border border-gray-200 rounded-2xl px-4 py-3 mb-5 flex flex-wrap items-center gap-3 justify-between">
                <div class="flex items-center gap-3 flex-wrap">
                    <p class="text-sm text-gray-500">
                        <span class="font-bold text-gray-900">{{ $products->total() }}</span> produk ditemukan
                    </p>

                    {{-- Active filter chips --}}
                    @if(request('category') && $activeCategory)
                        <a href="{{ route('products.index', request()->except('category', 'page')) }}"
                           class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold px-3 py-1 rounded-full hover:bg-emerald-100 transition-colors">
                            {{ $activeCategory->name }}
                            <span class="text-emerald-600">×</span>
                        </a>
                    @endif
                    @if(request('on_sale'))
                        <a href="{{ route('products.index', request()->except('on_sale', 'page')) }}"
                           class="inline-flex items-center gap-1.5 bg-red-50 border border-red-200 text-red-700 text-xs font-semibold px-3 py-1 rounded-full hover:bg-red-100 transition-colors">
                            Ada Diskon<span>×</span>
                        </a>
                    @endif
                    @if(request('featured'))
                        <a href="{{ route('products.index', request()->except('featured', 'page')) }}"
                           class="inline-flex items-center gap-1.5 bg-amber-50 border border-amber-200 text-amber-700 text-xs font-semibold px-3 py-1 rounded-full hover:bg-amber-100 transition-colors">
                            Unggulan <span>×</span>
                        </a>
                    @endif
                </div>

                <div class="flex items-center gap-4">

                    {{-- Sort Dropdown --}}
                    <form method="GET"
                        action="{{ route('products.index') }}"
                        id="sortForm">

                        @foreach(request()->except(['sort', 'page']) as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach

                        <select name="sort"
                                onchange="document.getElementById('sortForm').submit()"
                                class="bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-sm text-gray-700 outline-none focus:border-emerald-400 transition-colors cursor-pointer">

                            <option value="newest"
                                {{ request('sort') === 'newest' ? 'selected' : '' }}>
                                Terbaru
                            </option>

                            <option value="price_asc"
                                {{ request('sort') === 'price_asc' ? 'selected' : '' }}>
                                Harga Terendah
                            </option>

                            <option value="price_desc"
                                {{ request('sort') === 'price_desc' ? 'selected' : '' }}>
                                Harga Tertinggi
                            </option>

                            <option value="name_asc"
                                {{ request('sort') === 'name_asc' ? 'selected' : '' }}>
                                Nama A–Z
                            </option>

                        </select>

                    </form>

                    {{-- KATEGORI OPTION --}}
                    <div class="relative group">

                        {{-- BUTTON --}}
                        <button
                            class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2 text-sm font-medium hover:border-emerald-400 hover:text-emerald-600 transition">

                            Kategori

                            <svg xmlns="http://www.w3.org/2000/svg"
                                class="w-4 h-4 transition duration-300 group-hover:rotate-180"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor">

                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 9l-7 7-7-7"/>

                            </svg>

                        </button>

                        {{-- DROPDOWN --}}
                        <div
                            class="absolute right-0 top-full pt-3 w-56 z-50
                                opacity-0 invisible translate-y-2
                                group-hover:opacity-100
                                group-hover:visible
                                group-hover:translate-y-0
                                transition-all duration-300 ease-out">

                            <div class="bg-white rounded-2xl shadow-2xl border border-gray-100 p-2">

                                {{-- Semua Produk --}}
                                <a href="{{ route('products.index') }}"
                                class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition">

                                    <span>Semua Produk</span>

                                    <span class="text-xs bg-gray-100 px-2 py-1 rounded-full">
                                        {{ \App\Models\Product::count() }}
                                    </span>

                                </a>

                                {{-- CATEGORY LOOP --}}
                                @foreach($categories as $category)

                                    <a href="{{ route('products.index', ['category' => $category->slug]) }}"
                                    class="flex items-center justify-between px-4 py-3 rounded-xl hover:bg-emerald-50 hover:text-emerald-600 transition">

                                        <span>{{ $category->name }}</span>

                                        <span class="text-xs bg-gray-100 px-2 py-1 rounded-full">
                                            {{ $category->products_count }}
                                        </span>

                                    </a>

                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- Product Grid --}}
            @if($products->count() > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                        {{-- ↑ Kirim $product ke component. Setiap card mendapat data produknya sendiri --}}
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="bg-white border border-gray-200 rounded-2xl px-5 py-3.5 flex flex-col sm:flex-row items-center justify-between gap-3">
                    <p class="text-sm text-gray-400">
                        Menampilkan
                        <span class="font-semibold text-gray-700">{{ $products->firstItem() }}–{{ $products->lastItem() }}</span>
                        dari
                        <span class="font-semibold text-gray-700">{{ $products->total() }}</span>
                        produk
                    </p>
                    {{ $products->links() }}
                </div>

            @else
            {{-- Empty State --}}
            <div class="bg-white border border-gray-200 rounded-2xl py-20 text-center">

                <div class="w-20 h-20 mx-auto mb-6 rounded-full bg-emerald-50 flex items-center justify-center">
                    <svg class="w-10 h-10 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                    </svg>
                </div>

                <h3 class="font-bold text-gray-800 text-lg mb-2">
                    Produk tidak ditemukan
                </h3>

                <p class="text-gray-500 text-sm mb-6">
                    Produk yang Anda cari belum tersedia saat ini
                </p>

                <a href="{{ route('products.index') }}"
                class="inline-flex items-center gap-2 bg-emerald-700 text-white px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-emerald-800 transition-colors">
                    Lihat Semua Produk
                </a>

            </div>
            @endif
        </div>
    </div>
</div>

@endsection