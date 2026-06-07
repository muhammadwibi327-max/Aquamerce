@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', $product->short_description ?? $product->name)

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6 flex-wrap">
        <a href="{{ url('/') }}" class="hover:text-emerald-700 transition-colors">Beranda</a>
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('products.index') }}" class="hover:text-emerald-700 transition-colors">Produk</a>
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-emerald-700 transition-colors">
            {{ $product->category->name }}
        </a>
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-700 font-medium line-clamp-1">{{ $product->name }}</span>
    </nav>

    {{-- Product Detail --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 mb-14">

        {{-- ── Gambar Produk ── --}}
        <div>
            <div class="aspect-square bg-gray-50 rounded-2xl overflow-hidden border border-gray-100 mb-3">
                @if($product->primaryImage)
                    <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <svg class="w-24 h-24 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- Thumbnail gallery --}}
            @if($product->images->count() > 1)
                <div class="flex gap-2 overflow-x-auto pb-1">
                    @foreach($product->images as $img)
                        <div class="w-16 h-16 rounded-xl overflow-hidden border-2 border-gray-200 flex-shrink-0 cursor-pointer hover:border-emerald-400 transition-colors">
                            <img src="{{ asset('storage/' . $img->image_path) }}"
                                 class="w-full h-full object-cover" alt="">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ── Info Produk ── --}}
        <div>
            {{-- Category + Badges --}}
            <div class="flex items-center gap-2 mb-3">
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}"
                   class="text-xs font-bold uppercase tracking-widest text-emerald-700 hover:underline">
                    {{ $product->category->name }}
                </a>
                @if($product->hasDiscount())
                    <span class="bg-red-500 text-white text-xs font-bold px-2.5 py-0.5 rounded-full">
                        -{{ $product->discount_percent }}%
                    </span>
                @endif
                @if($product->is_featured)
                    <span class="bg-emerald-600 text-white text-xs font-bold px-2.5 py-0.5 rounded-full">★ Unggulan</span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-4">
                {{ $product->name }}
            </h1>

            {{-- Dummy Rating --}}
            @php
                $r  = round(4.0 + (($product->id * 7) % 10) / 10, 1);
                $rc = 15 + ($product->id * 37) % 320;
            @endphp
            <div class="flex items-center gap-3 mb-5 pb-5 border-b border-gray-100">
                <div class="flex text-amber-400 text-base gap-0.5">
                    @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= floor($r) ? 'text-amber-400' : 'text-gray-200' }}">★</span>
                    @endfor
                </div>
                <span class="font-bold text-gray-800">{{ number_format($r, 1) }}</span>
                <span class="text-gray-400 text-sm">({{ $rc }} ulasan)</span>
            </div>

            {{-- Harga --}}
            <div class="mb-6">
                @if($product->hasDiscount())
                    <p class="text-3xl font-extrabold text-gray-900">
                        Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                    </p>
                    <div class="flex items-center gap-3 mt-1">
                        <p class="text-base text-gray-400 line-through">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>
                        <span class="text-sm font-bold text-red-500">Hemat Rp {{ number_format($product->price - $product->discount_price, 0, ',', '.') }}</span>
                    </div>
                @else
                    <p class="text-3xl font-extrabold text-gray-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                @endif
            </div>

            {{-- Short Description --}}
            @if($product->short_description)
                <p class="text-gray-600 text-sm leading-relaxed mb-6">
                    {{ $product->short_description }}
                </p>
            @endif

            {{-- Stok --}}
            <div class="flex items-center gap-2 mb-6">
                <span class="text-sm text-gray-500">Stok:</span>
                @if($product->stock > 5)
                    <span class="text-sm font-semibold text-emerald-700"> Tersedia ({{ $product->stock }} unit)</span>
                @elseif($product->stock > 0)
                    <span class="text-sm font-semibold text-amber-600"> Hampir habis (sisa {{ $product->stock }})</span>
                @else
                    <span class="text-sm font-semibold text-red-500"> Stok habis</span>
                @endif
            </div>

{{-- CTA Buttons --}}
<div x-data="{ qty: 1 }" class="mt-6">

    <div class="flex flex-col sm:flex-row gap-4">

        {{-- Form Add to Cart --}}
        <form action="{{ route('cart.add', $product->id) }}"
              method="POST"
              class="flex gap-3 flex-1">
            @csrf

            {{-- Quantity --}}
            @if($product->stock > 0)
            <div class="flex items-center border-2 border-gray-200 rounded-2xl overflow-hidden bg-white shadow-sm">

                <button type="button"
                        @click="qty=Math.max(1, qty-1)"
                        class="w-11 h-12 flex items-center justify-center
                               text-gray-500 hover:bg-gray-100
                               transition font-bold text-lg">
                    −
                </button>

                <input type="number"
                       name="quantity"
                       x-model="qty"
                       min="1"
                       max="{{ $product->stock }}"
                       class="w-14 h-12 text-center
                              font-bold text-gray-900
                              border-x border-gray-200
                              outline-none">

                <button type="button"
                        @click="qty=Math.min({{ $product->stock }}, qty+1)"
                        class="w-11 h-12 flex items-center justify-center
                               text-gray-500 hover:bg-gray-100
                               transition font-bold text-lg">
                    +
                </button>

            </div>
            @endif

            {{-- Tombol Keranjang --}}
            <button type="submit"
                    {{ $product->stock == 0 ? 'disabled' : '' }}
                    class="flex-1 h-12 rounded-2xl
                           bg-emerald-700 text-white
                           font-bold text-sm
                           flex items-center justify-center gap-2
                           hover:bg-emerald-800
                           hover:shadow-lg
                           hover:-translate-y-0.5
                           transition-all
                           disabled:opacity-50">

                {{-- Icon Cart --}}
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor"
                     class="w-5 h-5">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M2.25 3h1.386a1.5 1.5 0 011.458 1.148L5.7 6.75m0 0h13.05l-1.125 5.625a1.5 1.5 0 01-1.47 1.125H8.1a1.5 1.5 0 01-1.47-1.125L5.7 6.75zm0 0L4.5 3m4.5 15a.75.75 0 100 1.5.75.75 0 000-1.5zm9 0a.75.75 0 100 1.5.75.75 0 000-1.5z"/>
                </svg>

                {{ $product->stock > 0 ? 'Tambah ke Keranjang' : 'Stok Habis' }}

            </button>

        </form>

{{-- Tombol Checkout Langsung --}}
<form action="{{ route('checkout.direct', $product->id) }}" method="GET">

    <input type="hidden"
           name="quantity"
           :value="qty">

    <button type="submit"
       class="h-12 px-6 rounded-2xl
              bg-gray-900 text-white
              font-bold text-sm
              flex items-center justify-center gap-2
              hover:bg-black
              hover:shadow-lg
              hover:-translate-y-0.5
              transition-all">

        Checkout

    </button>
</form>

      {{-- Wishlist     --}}
@auth

    @if($product->isWishlisted())

        {{-- SUDAH DI WISHLIST --}}
        <form action="{{ route('wishlist.destroy', $product) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="w-12 h-12 rounded-2xl
                       border-2 border-red-300
                       bg-red-50
                       flex items-center justify-center
                       hover:bg-red-100
                       transition-all">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="currentColor"
                     viewBox="0 0 24 24"
                     class="w-5 h-5 text-red-500">

                    <path d="M11.645 20.91l-.007-.003-.022-.012a15.247 15.247 0 01-1.736-1.07 25.18 25.18 0 01-2.928-2.292C4.688 15.36 2.25 12.225 2.25 8.25 2.25 5.35 4.6 3 7.5 3c1.74 0 3.29.832 4.25 2.123C12.71 3.832 14.26 3 16 3c2.9 0 5.25 2.35 5.25 5.25 0 3.975-2.438 7.11-4.702 9.283a25.175 25.175 0 01-2.928 2.292 15.253 15.253 0 01-1.736 1.07l-.022.012-.007.003-.002.001a.752.752 0 01-.704 0l-.002-.001z"/>
                </svg>

            </button>
        </form>

    @else

        {{-- BELUM DI WISHLIST --}}
        <form action="{{ route('wishlist.store', $product) }}"
              method="POST">

            @csrf

            <button
                type="submit"
                class="w-12 h-12 rounded-2xl
                       border-2 border-gray-200
                       flex items-center justify-center
                       hover:border-red-300
                       hover:bg-red-50
                       transition-all">

                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.8"
                     stroke="currentColor"
                     class="w-5 h-5 text-gray-400 hover:text-red-500">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>

            </button>
        </form>

    @endif

@endauth
    </div>

</div>

{{-- Flash message dari controller --}}
@if(session('success'))
    <div class="mt-3 flex items-center gap-2 bg-emerald-50 border border-emerald-200
                text-emerald-800 rounded-xl px-4 py-2.5 text-sm">
         {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="mt-3 flex items-center gap-2 bg-red-50 border border-red-200
                text-red-800 rounded-xl px-4 py-2.5 text-sm">
        ❌ {{ session('error') }}
    </div>
@endif

                        {{-- Trust badges --}}
                <div class="grid grid-cols-3 gap-3 mt-6 pt-5 border-t border-gray-100">

                    {{-- Gratis Ongkir --}}
                    <div class="text-center group">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-cyan-50 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-6 h-6 text-cyan-600">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0m3 0h7.5m-7.5 0V6.75A2.25 2.25 0 0 1 10.5 4.5h4.879a2.25 2.25 0 0 1 1.59.659l2.872 2.872a2.25 2.25 0 0 1 .659 1.591v9.128m-3-1.5a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">
                            Gratis Ongkir
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            Min. Rp 100K
                        </p>
                    </div>

                    {{-- Transaksi Aman --}}
                    <div class="text-center group">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-6 h-6 text-emerald-600">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-1.5 0h12a1.5 1.5 0 0 1 1.5 1.5v6A1.5 1.5 0 0 1 18 19.5H6A1.5 1.5 0 0 1 4.5 18v-6A1.5 1.5 0 0 1 6 10.5Z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">
                            Transaksi Aman
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            Pembayaran terjamin
                        </p>
                    </div>

                    {{-- Retur --}}
                    <div class="text-center group">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-50 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-6 h-6 text-amber-600">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.992 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865A8.25 8.25 0 0 1 17.834 6.165l3.181 3.182" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">
                            Retur 7 Hari
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            Garansi kualitas
                        </p>
                    </div>
                </div>
        </div>
    </div>

    {{-- Description --}}
    @if($product->description)
        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-14">
            <h2 class="font-bold text-gray-900 text-lg mb-4">Deskripsi Produk</h2>
            <div class="text-gray-600 text-sm leading-relaxed prose max-w-none">
                {!! nl2br(e($product->description)) !!}
            </div>
        </div>
    @endif

    {{-- Related Products --}}
    @if($related->count() > 0)
        <div>
            <div class="flex items-end justify-between mb-6">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 mb-1.5">Kategori yang Sama</p>
                    <h2 class="text-xl font-extrabold text-gray-900">Produk Terkait</h2>
                </div>
                <a href="{{ route('products.index', ['category' => $product->category->slug]) }}"
                   class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                    Lihat Semua
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach($related as $relatedProduct)
                    @include('partials.product-card', ['product' => $relatedProduct])
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection