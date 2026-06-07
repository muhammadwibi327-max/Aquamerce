{{--
    COMPONENT: resources/views/components/product-card.blade.php

    FUNGSI:
    Komponen product card yang bisa dipakai berulang di seluruh aplikasi.
    Mengandung tombol wishlist (icon ❤️) yang bisa add/remove wishlist.

    CARA PAKAI DI BLADE MANAPUN:
    <x-product-card :product="$product" />

    DATA YANG DIBUTUHKAN:
    - $product → object Product dari database

    CARA KERJA TOMBOL WISHLIST:
    1. Cek apakah produk sudah di-wishlist ($product->isWishlisted())
    2. Jika SUDAH → tampilkan ❤️ merah, form DELETE untuk un-wishlist
    3. Jika BELUM → tampilkan 🤍 kosong, form POST untuk add wishlist
    4. Jika BELUM LOGIN → klik redirect ke halaman login

    CATATAN:
    Komponen ini otomatis handle state login/logout user
--}}

@props(['product'])

<div class="bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md
            transition-all duration-200 group overflow-hidden">

    {{-- ============================================================ --}}
    {{-- GAMBAR PRODUK + TOMBOL WISHLIST --}}
    {{-- ============================================================ --}}
    <div class="relative overflow-hidden bg-gray-50 aspect-square">

        {{-- Link ke halaman detail produk --}}
        <a href="{{ url('/products/' . $product->id) }}" class="block w-full h-full">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover group-hover:scale-105
                            transition-transform duration-300">
            @else
                {{-- Placeholder gambar --}}
                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br
                            from-gray-50 to-gray-100">
                    <svg class="w-16 h-16 text-gray-200" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0
                              012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2
                              2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            @endif
        </a>

        {{-- ============================================================ --}}
        {{-- TOMBOL WISHLIST (ICON HATI) --}}
        {{-- Posisi: pojok kanan atas gambar produk --}}
        {{-- ============================================================ --}}
        <div class="absolute top-2.5 right-2.5">

            @auth
                {{-- ================================================== --}}
                {{-- USER SUDAH LOGIN: Tampilkan tombol wishlist --}}
                {{-- ================================================== --}}

                @if($product->isWishlisted())
                    {{-- -----------------------------------------------
                         KONDISI: Produk SUDAH ada di wishlist
                         Tampilkan: ❤️ hati merah (sudah di-wishlist)
                         Aksi klik: Hapus dari wishlist (DELETE request)
                    ----------------------------------------------- --}}
                    <form action="{{ route('wishlist.destroy', $product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                title="Hapus dari wishlist"
                                class="w-9 h-9 bg-white/90 backdrop-blur-sm shadow-md
                                       rounded-full flex items-center justify-center
                                       hover:bg-red-50 transition-all duration-200
                                       hover:scale-110 active:scale-95">
                            {{-- Hati MERAH = sudah di-wishlist --}}
                            <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791
                                3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457
                                1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621
                                5.274 5.181 0 4.069-5.136 8.625-11 14.402z"/>
                            </svg>
                        </button>
                    </form>

                @else
                    {{-- -----------------------------------------------
                         KONDISI: Produk BELUM ada di wishlist
                         Tampilkan: 🤍 hati kosong (belum di-wishlist)
                         Aksi klik: Tambah ke wishlist (POST request)
                    ----------------------------------------------- --}}
                    <form action="{{ route('wishlist.store', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                                title="Tambah ke wishlist"
                                class="w-9 h-9 bg-white/90 backdrop-blur-sm shadow-md
                                       rounded-full flex items-center justify-center
                                       hover:bg-red-50 transition-all duration-200
                                       hover:scale-110 active:scale-95">
                            {{-- Hati KOSONG = belum di-wishlist --}}
                            <svg class="w-5 h-5 text-gray-400 hover:text-red-400
                                        transition-colors" fill="none" stroke="currentColor"
                                 stroke-width="1.75" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935
                                      0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1
                                      3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                            </svg>
                        </button>
                    </form>
                @endif

            @else
                {{-- ================================================== --}}
                {{-- USER BELUM LOGIN: Redirect ke halaman login --}}
                {{-- Tampilkan tombol wishlist tapi saat diklik → login --}}
                {{-- ================================================== --}}
                <a href="{{ route('login') }}"
                   title="Login untuk menyimpan ke wishlist"
                   class="w-9 h-9 bg-white/90 backdrop-blur-sm shadow-md
                          rounded-full flex items-center justify-center
                          hover:bg-red-50 transition-all duration-200 hover:scale-110">
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor"
                         stroke-width="1.75" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935
                              0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1
                              3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </a>
            @endauth

        </div>

        {{-- Badge stok habis (opsional) --}}
        @if(isset($product->stock) && $product->stock == 0)
            <div class="absolute top-2.5 left-2.5 bg-gray-800/80 backdrop-blur-sm
                        text-white text-xs font-medium px-2 py-1 rounded-lg">
                Stok Habis
            </div>
        @endif

    </div>

    {{-- ============================================================ --}}
    {{-- INFO PRODUK --}}
    {{-- ============================================================ --}}
    <div class="p-4">

        {{-- Nama Produk --}}
        <h3 class="font-semibold text-gray-900 text-sm leading-snug line-clamp-2 mb-1
                   group-hover:text-cyan-600 transition-colors">
            <a href="{{ url('/products/' . $product->id) }}">
                {{ $product->name }}
            </a>
        </h3>

        {{-- Harga --}}
        <p class="text-cyan-600 font-bold text-base mb-3">
            Rp {{ number_format($product->price, 0, ',', '.') }}
        </p>

        {{-- Tombol Tambah ke Keranjang --}}
        <button class="w-full bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold
                       py-2.5 px-4 rounded-xl transition-colors duration-200 flex items-center
                       justify-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184
                      1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Tambah ke Keranjang
        </button>

    </div>
</div>