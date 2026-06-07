{{--
    VIEW: resources/views/wishlist/index.blade.php

    FUNGSI:
    Halaman yang menampilkan semua produk yang sudah di-wishlist user.
    Diakses via: GET /wishlist (route name: wishlist.index)

    DATA YANG DITERIMA DARI CONTROLLER:
    - $wishlists → Collection berisi object Wishlist, masing-masing dengan relasi ->product

    STRUKTUR DATA:
    foreach $wishlists as $item:
        $item->product->name  → nama produk
        $item->product->price → harga produk
        $item->product->image → gambar produk
        $item->created_at     → kapan di-wishlist

    CARA HAPUS DARI WISHLIST:
    Form dengan method DELETE dikirim ke route wishlist.destroy
    Laravel tidak support DELETE dari form HTML biasa,
    maka kita pakai @method('DELETE') untuk spoofing method
--}}

@extends('layouts.app')

@section('title', 'Wishlist Saya - Aquamerce')

@section('content')

{{-- ============================================================ --}}
{{-- HEADER HALAMAN WISHLIST --}}
{{-- ============================================================ --}}
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ url('/') }}" class="hover:text-cyan-600 transition-colors">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-800 font-medium">Wishlist Saya</span>
        </nav>

        {{-- Judul Halaman --}}
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-50 to-pink-50 border border-red-100 flex items-center justify-center shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="2"
                        stroke="currentColor"
                        class="w-6 h-6 text-red-500">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M21.435 4.582a5.54 5.54 0 00-7.84 0L12 6.177l-1.595-1.595a5.54 5.54 0 00-7.84 7.84l1.595 1.595L12 21.857l7.84-7.84 1.595-1.595a5.54 5.54 0 000-7.84z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Wishlist Saya</h1>
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ $wishlists->count() }} produk tersimpan
                    </p>
                </div>
            </div>

            {{-- Link ke halaman produk --}}
            <a href="{{ url('/products') }}"
               class="hidden sm:flex items-center gap-2 text-sm text-emerald-600 hover:text-emerald-700 font-medium transition-colors"
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 19l-7-7 7-7"/>
                </svg>
                Lanjut Belanja
            </a>
        </div>

        {{-- ============================================================ --}}
        {{-- FLASH MESSAGES (Notifikasi sukses/error/info) --}}
        {{-- ============================================================ --}}
        @if(session('success'))
            <div class="mb-6 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800
                        rounded-xl px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1
                    1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414
                    0l4-4z" clip-rule="evenodd"/>
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 flex items-center gap-3 bg-blue-50 border border-blue-200 text-blue-800
                        rounded-xl px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-blue-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0
                    00-2 0v4a1 1 0 002 0V6zm-1 8a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                </svg>
                {{ session('info') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 flex items-center gap-3 bg-red-50 border border-red-200 text-red-800
                        rounded-xl px-4 py-3 text-sm">
                <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM8.707 7.293a1
                    1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293
                    1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10
                    8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- ============================================================ --}}
        {{-- EMPTY STATE: Ditampilkan jika wishlist kosong --}}
        {{-- ============================================================ --}}
        @if($wishlists->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm py-20 text-center">
                {{-- Ilustrasi hati kosong --}}
                <div class="flex justify-center mb-6">
                    <div class="w-24 h-24 bg-red-50 rounded-full flex items-center justify-center">
                        <svg class="w-12 h-12 text-red-200" fill="none" stroke="currentColor"
                             stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597
                                  1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1
                                  3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                        </svg>
                    </div>
                </div>

                <h2 class="text-xl font-semibold text-gray-800 mb-2">
                    Wishlist kamu masih kosong
                </h2>
                <p class="text-gray-500 text-sm mb-8 max-w-sm mx-auto">
                    Simpan produk favorit kamu dengan menekan ikon ❤️ pada produk yang kamu sukai.
                    Produk tersimpan akan muncul di sini.
                </p>

                <a href="{{ url('/products') }}"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white
                          font-semibold px-6 py-3 rounded-xl transition-colors duration-200 text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Jelajahi Produk
                </a>
            </div>

        {{-- ============================================================ --}}
        {{-- DAFTAR PRODUK WISHLIST --}}
        {{-- ============================================================ --}}
        @else
            {{-- Grid produk wishlist --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

                @foreach($wishlists as $item)
                    {{--
                        $item         → object Wishlist
                        $item->product → object Product (dari eager loading with('product'))
                    --}}
                    @if($item->product) {{-- Guard: pastikan produk masih ada --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm
                                    hover:shadow-md transition-all duration-200 group overflow-hidden">

{{-- Gambar Produk --}}
<div class="relative overflow-hidden bg-gray-50 aspect-square">

    @if($item->product->primaryImage)

        <img
            src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}"
            alt="{{ $item->product->name }}"
            class="w-full h-full object-cover group-hover:scale-105
                   transition-transform duration-300">

    @else

        {{-- Placeholder jika tidak ada gambar --}}
        <div class="w-full h-full flex items-center justify-center">

            <svg class="w-16 h-16 text-gray-200"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                      d="M4 16l4.586-4.586a2 2 0
                      012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828
                      0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0
                      00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>

        </div>

    @endif

    {{-- Badge tanggal ditambahkan --}}
    <div class="absolute bottom-2 left-2 bg-black/50 backdrop-blur-sm
                text-white text-xs px-2 py-1 rounded-lg">

        {{ $item->created_at->diffForHumans() }}

    </div>
</div>

{{-- Info Produk --}}
<div class="p-4">

    {{-- Nama Produk --}}
    <h3 class="font-semibold text-gray-900 text-sm leading-snug
               line-clamp-2 mb-1 group-hover:text-emerald-600
               transition-colors">

        <a href="{{ route('products.show', $item->product->slug) }}">
            {{ $item->product->name }}
        </a>

    </h3>

    {{-- Harga --}}
    <p class="text-emerald-600 font-bold text-base mb-3">
        Rp {{ number_format($item->product->price, 0, ',', '.') }}
        </p>

                                {{-- Tombol Aksi --}}
                                <div class="flex gap-2">
                                   {{-- Tombol Tambah ke Keranjang --}}
                                <form action="{{ route('cart.add', $item->product) }}"
                                    method="POST"
                                    class="flex-1">

                                    @csrf

                                    {{-- Quantity default --}}
                                    <input type="hidden"
                                        name="quantity"
                                        value="1">

                                   <button type="submit"
                                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white
                                                text-xs font-semibold py-2 px-3 rounded-lg
                                                transition-colors duration-200 flex items-center
                                                justify-center gap-1.5">

                                        <svg class="w-3.5 h-3.5"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24">

                                            <path stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M3 3h2l.4 2M7 13h10l4-8H5.4
                                                M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707
                                                1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0
                                                11-4 0 2 2 0 014 0z"/>

                                        </svg>

                                        Keranjang
                                    </button>

                                </form>

                                    {{-- Tombol Hapus dari Wishlist --}}
                                    {{--
                                        CARA HAPUS WISHLIST:
                                        1. Buat form dengan method="POST"
                                        2. Tambah @method('DELETE') untuk method spoofing
                                        3. Tambah @csrf untuk keamanan
                                        4. Submit form saat tombol diklik
                                        5. Controller destroy() akan dijalankan
                                    --}}
                                    <form action="{{ route('wishlist.destroy', $item->product) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus produk ini dari wishlist?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white
                                                    text-xs font-semibold py-2 px-3 rounded-lg
                                                    transition-colors duration-200 flex items-center
                                                    justify-center gap-1.5">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402
                                                0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501
                                                5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447
                                                2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136
                                                8.625-11 14.402z"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

            </div>

            {{-- Link lanjut belanja (mobile) --}}
            <div class="mt-8 text-center sm:hidden">
                <a href="{{ url('/products') }}"
                   class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-700
                            font-medium text-sm transition-colors"
                          font-medium text-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Lanjut Belanja
                </a>
            </div>
        @endif

    </div>
</div>

@endsection