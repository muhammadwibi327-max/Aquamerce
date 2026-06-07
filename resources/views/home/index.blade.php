@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description', 'Aquamerce - Temukan produk premium terbaik dengan harga terjangkau')

@section('content')



{{-- ================================================================
     HERO SECTION
================================================================ --}}
<section class="relative w-full">

{{-- HERO CARD --}}
<div
    class="relative w-full
    h-[calc(100vh-100px)]
    overflow-hidden
    rounded-none
    shadow-[0_20px_80px_rgba(0,0,0,0.25)]
    bg-cover bg-center"
    style="background-image:url('{{ asset('images/bg.png') }}')">

        {{-- Background Decoration --}}
        <div class="absolute top-0 right-0 w-96 h-96 bg-white/5 rounded-full -translate-y-1/3 translate-x-1/3"></div>

        <div class="absolute bottom-0 left-1/4 w-64 h-64 bg-white/5 rounded-full translate-y-1/2"></div>

        {{-- Bubble Effect --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <span class="bubble w-4 h-4 left-[10%] bottom-0"></span>
            <span class="bubble w-6 h-6 left-[25%] bottom-[-20px]"></span>
            <span class="bubble w-3 h-3 left-[40%] bottom-[10px]"></span>
            <span class="bubble w-8 h-8 left-[55%] bottom-[-30px]"></span>
            <span class="bubble w-5 h-5 left-[70%] bottom-0"></span>
            <span class="bubble w-4 h-4 left-[85%] bottom-[20px]"></span>
            <span class="bubble w-4 h-4 left-[10%] bottom-0"></span>
            <span class="bubble w-6 h-6 left-[25%] bottom-[-20px]"></span>
            <span class="bubble w-3 h-3 left-[40%] bottom-[10px]"></span>
            <span class="bubble w-8 h-8 left-[55%] bottom-[-30px]"></span>
            <span class="bubble w-5 h-5 left-[70%] bottom-0"></span>
            <span class="bubble w-4 h-4 left-[85%] bottom-[20px]"></span>
        </div>

        {{-- Swimming Fish --}}
<!-- <img
    src="{{ asset('images/ikan.png') }}"
    class="fish-swim absolute bottom-24 left-0 w-20 opacity-80 z-10"
    
    alt="ikan"
/> -->

        {{-- Hero Content --}}
        <div class="relative px-8 sm:px-10 lg:px-16 py-8 lg:py-0 h-full">

            <div class="relative px-8 sm:px-10 lg:px-16 h-full">
                <div class="grid lg:grid-cols-2 h-full items-center">

                        {{-- TEXT SIDE --}}
                    <div class="mt-6">

                        {{-- Badge --}}
                        <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 rounded-full px-4 py-2 mb-6">
                            <div class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></div>

                            <span class="text-emerald-300 text-xs font-bold uppercase tracking-widest">
                                Marketplace Ikan Hias Terpercaya
                            </span>
                        </div>

                    {{-- Heading --}}
                    <h1 class="text-4xl sm:text-5xl lg:text-4xl font-extrabold text-white leading-tight">

                        Urusan ikan hias

                        <span class="text-emerald-400 block">
                            Kami,
                        </span>

                        Pakarnya

                    </h1>

                    {{-- Description --}}
                    <p class="text-emerald-100/80 mt-6 text-lg leading-relaxed max-w-lg">

                       Jelajahi koleksi ikan hias terbaik untuk mempercantik akuarium Anda.
                        Kualitas unggul, harga bersaing, dan layanan terpercaya.

                    </p>

                    {{-- Button --}}
                    <div class="flex flex-col sm:flex-row gap-4 mt-8">

                        <a href="{{ url('/products') }}"
                           class="inline-flex items-center justify-center gap-2
                           bg-white text-emerald-900
                           px-8 py-3.5 rounded-full
                           font-bold hover:scale-105
                           transition duration-300">

                            Jelajahi Produk

                            <svg class="w-4 h-4"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">

                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2.5"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"
                                />
                            </svg>

                        </a>

                        <a href="{{ url('/products') }}"
                           class="inline-flex items-center justify-center
                           border border-white/30
                           text-white
                           px-8 py-3.5
                           rounded-full
                           hover:bg-white/10
                           transition duration-300">

                            Lihat Kategori

                        </a>

                    </div>

                    {{-- Statistics --}}
                    <div class="flex flex-wrap gap-10 mt-8 pt-6 border-t border-white/10">

                        <div>
                            <p class="text-3xl font-extrabold text-white">10K+</p>
                            <p class="text-sm text-emerald-400">Produk Tersedia</p>
                        </div>

                        <div>
                            <p class="text-3xl font-extrabold text-white">50K+</p>
                            <p class="text-sm text-emerald-400">Pembeli Aktif</p>
                        </div>

                        <div>
                            <p class="text-3xl font-extrabold text-white">4.9★</p>
                            <p class="text-sm text-emerald-400">Rating Rata-rata</p>
                        </div>

                    </div>

                </div>

                {{-- IMAGE SIDE --}}
                <div class="relative flex justify-end items-center">

                    {{-- Glow --}}
    <div class="absolute w-[450px] h-[450px] bg-emerald-400/10 rounded-full blur-3xl"></div>

    {{-- Circle --}}
    <div class="absolute w-[400px] h-[400px] border border-white/10 rounded-full"></div>

    {{-- IKAN WRAPPER (GERAK) --}}
    <div class="fish-swim absolute right-0">
<img
    src="{{ asset('images/ikan-hero.png') }}"
    class="fish-swim w-[600px] lg:w-[900px] max-w-none object-contain"
    alt="Ikan Hero"
/>
                    <!-- {{-- Small fish --}}
                    <img
                        src="{{ asset('images/ikan-cupan') }}"
                        class="absolute left-10 top-20 w-[220px] animate-float z-20"
                    >

                    {{-- Main fish --}}
                    <img
                        src="{{ asset('images/ikan') }}"
                        class="relative z-10 w-[320px] lg:w-[400px] object-contain animate-float2"
                    >
                    -->

                </div>

            </div>

        </div>

    </div>

</section>
{{-- ================================================================
     FEATURES BAR
================================================================ --}}
<section class="features-section">

    <div class="features-container">

        @php
        $features = [
            [
                'icon' => 'bi-truck',
                'title' => 'Gratis Ongkir',
                'desc' => 'Pembelian ≥ Rp 100.000'
            ],
            [
                'icon' => 'bi-shield-check',
                'title' => 'Transaksi Aman',
                'desc' => 'Dijamin & terenkripsi'
            ],
            [
                'icon' => 'bi-arrow-repeat',
                'title' => 'Retur Mudah',
                'desc' => 'Retur dalam 7 hari'
            ],
            [
                'icon' => 'bi-headset',
                'title' => 'Support 24/7',
                'desc' => 'Siap membantu kapanpun'
            ],
        ];
        @endphp

        <div class="features-wrapper">
            @foreach($features as $feature)
                <div class="feature-box">

                    <i class="bi {{ $feature['icon'] }}"></i>

                    <div>
                        <h4>{{ $feature['title'] }}</h4>
                        <p>{{ $feature['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</section>


{{-- ================================================================
     FEATURED PRODUCTS
================================================================ --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 mb-2">Pilihan Pelanggan</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Produk Unggulan</h2>
            </div>
            <a href="{{ url('/products?featured=1') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($featured_products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach($featured_products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <p class="text-4xl mb-3">🛍️</p>
                <p class="text-sm">Belum ada produk unggulan. Tandai <code class="bg-gray-100 px-1 rounded">is_featured = true</code> di seeder.</p>
            </div>
        @endif
    </div>
</section>

{{-- ================================================================
     PROMO BANNER
================================================================ --}}
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-emerald-900 to-emerald-700 rounded-3xl overflow-hidden relative">
            <div class="absolute right-0 top-0 w-1/3 h-full bg-white/5 rounded-l-full pointer-events-none"></div>
            <div
    class="rounded-3xl overflow-hidden relative bg-cover bg-center"
    style="background-image: url('{{ asset('images/bg-promo.png') }}');">
            <div class="relative px-8 sm:px-16 py-14">
                <div class="max-w-lg">
                    <p class="text-xs font-bold uppercase tracking-widest text-emerald-300 mb-3">Penawaran Spesial</p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white">
                        Diskon Hingga <span class="text-emerald-400">50%</span>
                    </h2>
                    <p class="text-emerald-200/80 mt-3 text-sm leading-relaxed">
                        Jangan lewatkan promo eksklusif minggu ini. Produk pilihan dengan harga terendah, hanya hari ini!
                    </p>
                    <a href="{{ url('/products?sale=1') }}"
                       class="inline-flex items-center gap-2 mt-6 bg-white text-emerald-900 px-7 py-3 rounded-full font-bold hover:bg-emerald-50 transition-all">
                        Belanja Sekarang
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Alur Pemesanan --}}
<section class="bg-white py-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Heading --}}
        <div class="text-center mb-16">
            <span class="inline-flex items-center px-5 py-2 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold tracking-wide uppercase">
                Cara Berbelanja
            </span>

            <h2 class="mt-5 text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                Alur Pemesanan
            </h2>

            <p class="mt-5 text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
                Belanja ikan hias premium kini lebih mudah. Ikuti langkah-langkah berikut
                untuk melakukan pemesanan hingga produk siap diproses oleh admin dan
                dikirim ke lokasi Anda.
            </p>
        </div>

        {{-- Steps Container --}}
        <div class="relative">
            {{-- Connecting Line (Desktop) --}}
            <div class="hidden lg:block absolute top-10 left-0 right-0 h-0.5 bg-emerald-100"></div>

            {{-- Grid Start --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8">

                {{-- Step 1 --}}
                <div class="relative text-center group">
                    <div class="relative z-10 w-20 h-20 mx-auto rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center mb-6 shadow-sm group-hover:shadow-md group-hover:border-emerald-400 transition-all duration-300 group-hover:-translate-y-1">
                        {{-- Icon Fish --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-10 h-10 text-emerald-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16 12c0-3 2-5 5-6-1 3-1 9 0 12-3-1-5-3-5-6z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 12c3-4 7-6 11-6s7 2 7 6-3 6-7 6-8-2-11-6z" />
                            <circle cx="10" cy="10" r="1" fill="currentColor"/>
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold tracking-wider uppercase mb-3">
                        Langkah 01
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        Pilih Ikan
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed px-2">
                        Temukan ikan hias favorit sesuai kebutuhan dan keinginan Anda.
                    </p>
                </div>
                {{-- /Step 1 --}}

                {{-- Step 2 --}}
                <div class="relative text-center group">
                    <div class="relative z-10 w-20 h-20 mx-auto rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center mb-6 shadow-sm group-hover:shadow-md group-hover:border-emerald-400 transition-all duration-300 group-hover:-translate-y-1">
                        {{-- Shopping Bag Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-10 h-10 text-emerald-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 8V6a6 6 0 1112 0v2" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 8h16l-1 11a2 2 0 01-2 2H7a2 2 0 01-2-2L4 8z" />
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold tracking-wider uppercase mb-3">
                        Langkah 02
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        Masukkan Keranjang
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed px-2">
                        Tambahkan produk yang dipilih ke dalam keranjang belanja.
                    </p>
                </div>
                {{-- /Step 2 --}}

                {{-- Step 3 --}}
                <div class="relative text-center group">
                    <div class="relative z-10 w-20 h-20 mx-auto rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center mb-6 shadow-sm group-hover:shadow-md group-hover:border-emerald-400 transition-all duration-300 group-hover:-translate-y-1">
                        {{-- Credit Card Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-10 h-10 text-emerald-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor">
                            <rect x="2" y="5" width="20" height="14" rx="2" ry="2" />
                            <line x1="2" y1="10" x2="22" y2="10" />
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold tracking-wider uppercase mb-3">
                        Langkah 03
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        Lanjut Checkout
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed px-2">
                        Periksa kembali produk dan jumlah pesanan sebelum melanjutkan.
                    </p>
                </div>
                {{-- /Step 3 --}}

                {{-- Step 4 --}}
                <div class="relative text-center group">
                    <div class="relative z-10 w-20 h-20 mx-auto rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center mb-6 shadow-sm group-hover:shadow-md group-hover:border-emerald-400 transition-all duration-300 group-hover:-translate-y-1">
                        {{-- Location Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-10 h-10 text-emerald-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 21s-6-5.686-6-11a6 6 0 1112 0c0 5.314-6 11-6 11z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold tracking-wider uppercase mb-3">
                        Langkah 04
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        Isi Data Pengiriman
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed px-2">
                        Lengkapi alamat penerima dan informasi kontak dengan benar.
                    </p>
                </div>
                {{-- /Step 4 --}}

                {{-- Step 5 --}}
                <div class="relative text-center group">
                    <div class="relative z-10 w-20 h-20 mx-auto rounded-2xl bg-emerald-50 border-2 border-emerald-200 flex items-center justify-center mb-6 shadow-sm group-hover:shadow-md group-hover:border-emerald-400 transition-all duration-300 group-hover:-translate-y-1">
                        {{-- Chat / WhatsApp Icon --}}
                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="w-10 h-10 text-emerald-600"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="2"
                            stroke="currentColor">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M21 15a4 4 0 01-4 4H8l-5 3V7a4 4 0 014-4h10a4 4 0 014 4v8z" />
                        </svg>
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-xs font-bold tracking-wider uppercase mb-3">
                        Langkah 05
                    </span>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">
                        Konfirmasi via WhatsApp
                    </h3>
                    <p class="text-sm text-gray-500 leading-relaxed px-2">
                        Admin akan menerima pesanan dan membantu proses pembayaran serta pengiriman.
                    </p>
                </div>
                {{-- /Step 5 --}}

            </div>
            {{-- /Grid --}}
        </div>
        {{-- /Steps Container --}}

        {{-- Bottom CTA --}}
        <div class="mt-16 text-center">
            <a href="{{ url('/products?sale=1') }}" class="inline-flex items-center px-8 py-3 rounded-xl bg-emerald-600 text-white font-semibold text-base hover:bg-emerald-700 transition-colors duration-300 shadow-lg shadow-emerald-200">
                Mulai Belanja Sekarang
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
            <p class="mt-4 text-sm text-gray-400">
                Butuh bantuan? Hubungi tim support kami kapan saja.
            </p>
        </div>

    </div>
</section>

{{-- ================================================================
     NEW ARRIVALS
================================================================ --}}
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-700 mb-2">Baru Masuk</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Produk Terbaru</h2>
            </div>
            <a href="{{ url('/products?new=1') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800 flex items-center gap-1">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        @if($new_products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                @foreach($new_products as $product)
                    @include('partials.product-card', ['product' => $product])
                @endforeach
            </div>
        @else
            <div class="text-center py-12 text-gray-400">
                <p class="text-4xl mb-3">✨</p>
                <p class="text-sm">Belum ada produk. Jalankan: <code class="bg-gray-100 px-2 py-0.5 rounded text-gray-600">php artisan db:seed</code></p>
            </div>
        @endif
    </div>
</section>

{{-- Pengiriman & Pembayaran --}}
<section class="bg-slate-50 py-20 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center mb-14">
            <span class="inline-flex items-center px-5 py-2 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold tracking-wide uppercase">
                Layanan Kami
            </span>
            <h2 class="mt-5 text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight">
                Pengiriman & Pembayaran
            </h2>
            <p class="mt-5 text-lg text-gray-500 max-w-2xl mx-auto leading-relaxed">
                Kami memastikan pengalaman berbelanja Anda lancar dari proses pemesanan hingga produk sampai di tangan.
            </p>
        </div>

        <div class="grid lg:grid-cols-2 gap-8">

            {{-- Metode Pengiriman --}}
            <div class="bg-white rounded-3xl p-8 lg:p-10 shadow-sm border border-gray-100 hover:shadow-lg hover:border-emerald-100 transition-all duration-300 group">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center shrink-0 group-hover:bg-emerald-100 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25M17.25 4.5l-5.25 5.25m0 0l-5.25-5.25m5.25 5.25V3.75" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-emerald-600 font-semibold text-sm tracking-wide uppercase">
                            PENGIRIMAN
                        </span>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Metode Pengiriman
                        </h2>
                    </div>
                </div>

                <p class="text-gray-500 leading-relaxed mb-8">
                    Kami bekerja sama dengan jasa ekspedisi terpercaya untuk memastikan ikan hias tiba dengan aman dan cepat ke lokasi Anda.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25M17.25 4.5l-5.25 5.25m0 0l-5.25-5.25m5.25 5.25V3.75" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">J&T Express</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25M17.25 4.5l-5.25 5.25m0 0l-5.25-5.25m5.25 5.25V3.75" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">JNE</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25M17.25 4.5l-5.25 5.25m0 0l-5.25-5.25m5.25 5.25V3.75" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">SiCepat</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25M17.25 4.5l-5.25 5.25m0 0l-5.25-5.25m5.25 5.25V3.75" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">Ninja Xpress</span>
                    </div>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                        <p class="text-sm text-emerald-700 leading-relaxed">
                            Pengiriman dilakukan dengan packaging khusus untuk menjaga kualitas air dan suhu selama perjalanan.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Metode Pembayaran --}}
            <div class="bg-white rounded-3xl p-8 lg:p-10 shadow-sm border border-gray-100 hover:shadow-lg hover:border-emerald-100 transition-all duration-300 group">
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-50 flex items-center justify-center shrink-0 group-hover:bg-emerald-100 transition-colors duration-300">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                        </svg>
                    </div>
                    <div>
                        <span class="text-emerald-600 font-semibold text-sm tracking-wide uppercase">
                            PEMBAYARAN
                        </span>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Metode Pembayaran
                        </h2>
                    </div>
                </div>

                <p class="text-gray-500 leading-relaxed mb-8">
                    Lakukan pembayaran dengan berbagai metode yang mudah, cepat, dan aman sesuai kebutuhan Anda.
                </p>

                <div class="grid grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">DANA</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">OVO</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">GoPay</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">ShopeePay</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">Transfer Bank</span>
                    </div>

                    <div class="flex items-center gap-3 p-4 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 cursor-default">
                        <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z" />
                            </svg>
                        </div>
                        <span class="font-semibold text-gray-800 text-sm">QRIS</span>
                    </div>
                </div>

                <div class="mt-6 p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <div class="flex items-start gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.105 3.34 9.44 7.982 10.936.325.108.67.064.964-.116l2.876-1.58a.75.75 0 00-.364-1.391l-2.876.581a.75.75 0 01-.878-.636l-.327-2.907a.75.75 0 01.53-.838l2.907-.582a.75.75 0 00.838-.53l.582-2.907a.75.75 0 01.636-.878l2.876-.581a.75.75 0 00.116-.964 11.959 11.959 0 00-3.598-6.151z" />
                        </svg>
                        <p class="text-sm text-emerald-700 leading-relaxed">
                            Semua transaksi dilindungi dengan enkripsi dan verifikasi otomatis untuk keamanan maksimal.
                        </p>
                    </div>
                </div>
            </div>

        </div>

        {{-- Packaging & Keamanan Pengiriman --}}
        <div class="mt-12 bg-white rounded-3xl p-8 lg:p-10 shadow-sm border border-gray-100">
    <div class="text-center mb-10">
        <span class="inline-flex items-center px-5 py-2 rounded-full bg-emerald-50 text-emerald-700 text-sm font-semibold tracking-wide uppercase">
            Keamanan Terjamin
        </span>
        <h3 class="mt-4 text-3xl font-extrabold text-gray-900 tracking-tight">
            Standar Packaging Kami
        </h3>
        <p class="mt-3 text-gray-500 max-w-2xl mx-auto leading-relaxed">
            Setiap pengiriman ikan hias dilengkapi dengan sistem packaging bertingkat untuk memastikan ikan sampai dalam kondisi prima.
        </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Packaging 1: Plastik Khusus --}}
        <div class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 7.5l-.625 10.632a2.25 2.25 0 01-2.247 2.118H6.622a2.25 2.25 0 01-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">
                Plastik Khusus Ikan
            </h4>
            <p class="text-sm text-gray-500 leading-relaxed">
                Menggunakan plastik berkualitas yang kuat dan tahan bocor.
            </p>
        </div>

        {{-- Packaging 2: Oksigen Murni --}}
        <div class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12.75 3.03v.568c0 .334.148.65.405.864l1.068.89c.442.369.535 1.01.216 1.49l-.51.766a2.25 2.25 0 01-1.161.886l-.143.048a1.107 1.107 0 00-.57 1.664c.369.555.169 1.307-.427 1.605L9 13.125l.423 1.059a.956.956 0 01-1.652.928l-.679-.906a1.125 1.125 0 00-1.906.172L4.5 15.75l-.612.153M12.75 3.031a9 9 0 00-8.862 12.872M12.75 3.031a9 9 0 016.69 14.036m0 0l-.177-.529A2.25 2.25 0 0017.128 15H16.5l-.324-.324a1.453 1.453 0 00-2.328.377l-.036.073a1.586 1.586 0 01-.982.816l-.99.282c-.55.157-.894.702-.8 1.267l.073.438c.08.474.49.821.97.821.846 0 1.598.542 1.865 1.345l.215.643m5.276-3.67a9.012 9.012 0 01-5.276 3.67m0 0a9 9 0 01-10.275-4.835M15.75 9c0 .896-.393 1.7-1.016 2.25" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">
                Oksigen Murni
            </h4>
            <p class="text-sm text-gray-500 leading-relaxed">
                Kantong diisi oksigen untuk menjaga ikan tetap hidup selama perjalanan.
            </p>
        </div>

        {{-- Packaging 3: Pelindung Suhu --}}
        <div class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.362 5.214A8.252 8.252 0 0112 21 8.25 8.25 0 016.038 7.048 8.287 8.287 0 009 9.6a8.983 8.983 0 013.361-6.867 8.21 8.21 0 003 2.48z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18a3.75 3.75 0 00.495-7.467 5.99 5.99 0 00-1.925 3.546 5.974 5.974 0 01-2.133-1A3.75 3.75 0 0012 18z" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">
                Pelindung Suhu
            </h4>
            <p class="text-sm text-gray-500 leading-relaxed">
                Menggunakan lapisan pelindung untuk membantu menjaga suhu tetap stabil.
            </p>
        </div>

        {{-- Packaging 4: Double Packing --}}
        <div class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.105 3.34 9.44 7.982 10.936.325.108.67.064.964-.116l2.876-1.58a.75.75 0 00-.364-1.391l-2.876.581a.75.75 0 01-.878-.636l-.327-2.907a.75.75 0 01.53-.838l2.907-.582a.75.75 0 00.838-.53l.582-2.907a.75.75 0 01.636-.878l2.876-.581a.75.75 0 00.116-.964 11.959 11.959 0 00-3.598-6.151z" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">
                Double Packing
            </h4>
            <p class="text-sm text-gray-500 leading-relaxed">
                Dikemas berlapis untuk meminimalkan risiko kebocoran dan kerusakan.
            </p>
        </div>

        {{-- Packaging 5: Pengecekan Kesehatan --}}
        <div class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">
                Pengecekan Kesehatan
            </h4>
            <p class="text-sm text-gray-500 leading-relaxed">
                Ikan diperiksa terlebih dahulu sebelum dikirim.
            </p>
        </div>

        {{-- Packaging 6: Pengiriman Cepat --}}
        <div class="p-6 rounded-2xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50 hover:border-emerald-200 transition-all duration-300 group">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25M17.25 4.5l-5.25 5.25m0 0l-5.25-5.25m5.25 5.25V3.75" />
                </svg>
            </div>
            <h4 class="font-bold text-gray-900 mb-2">
                Pengiriman Cepat
            </h4>
            <p class="text-sm text-gray-500 leading-relaxed">
                Bekerja sama dengan ekspedisi terpercaya untuk mempercepat proses pengiriman.
            </p>
        </div>

    </div>
</div>
</section>

<section class="py-20 bg-slate-50">
    <div class="max-w-7xl mx-auto px-6">

        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold">
                Apa Kata Pelanggan Kami
            </h2>

            <p class="text-gray-500 mt-2">
                Testimoni dari pelanggan yang telah membeli produk Aquamerce.
            </p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">

            @foreach($testimonials as $testimonial)

            <div class="bg-white p-6 rounded-3xl shadow-sm">

                <div class="mb-3 text-yellow-500">
                    {!! str_repeat('⭐', $testimonial->rating) !!}
                </div>

                <p class="text-gray-600 italic">
                    "{{ $testimonial->comment }}"
                </p>

                <div class="mt-5 border-t pt-4">
                    <div class="font-semibold">
                        {{ $testimonial->user->name }}
                    </div>

                    <div class="text-sm text-gray-500">
                        Membeli {{ $testimonial->product->name }}
                    </div>
                </div>

            </div>

            @endforeach

        </div>

    </div>
</section>
@endsection