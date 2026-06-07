@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')

<!-- Hero Section -->
<div class="relative text-white overflow-hidden">

            <!-- Background Image -->
<div
    class="absolute inset-0 bg-cover bg-center scale-110"
    style="background-image: url('{{ asset('images/bg-about.jpg') }}');">
</div>

<div class="absolute inset-0 bg-gradient-to-r from-emerald-200/0 via-teal-900/70 to-cyan-900/80"></div>

          


    <!-- Decorative bubbles -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        
        <div class="absolute top-10 left-10 w-32 h-32 bg-white/10 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute top-1/3 right-20 w-48 h-48 bg-teal-400/20 rounded-full blur-2xl"></div>
        <div class="absolute bottom-10 left-1/3 w-24 h-24 bg-emerald-300/15 rounded-full blur-lg"></div>
        <div class="absolute top-20 right-1/3 w-16 h-16 bg-white/5 rounded-full"></div>
    </div>
    
    <div class="relative max-w-7xl mx-auto px-4 py-24 text-center">
        <div class="inline-flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full text-sm font-medium mb-6 border border-white/30">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
            </svg>
            Sejak 2026
        </div>
        <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
            Tentang <span class="text-emerald-300">Aquamerce</span>
        </h1>
        <p class="text-xl md:text-2xl text-emerald-100 max-w-3xl mx-auto leading-relaxed">
            Destinasi terpercaya bagi pecinta ikan hias dengan komitmen pada kualitas dan kelestarian
        </p>
    </div>
    
    <!-- Wave divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full">
            <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
        </svg>
    </div>
</div>

<!-- Story Section -->
<div class="max-w-7xl mx-auto px-4 py-20">
    <div class="grid md:grid-cols-2 gap-16 items-center">
        <!-- Image -->
        <div class="relative group">
            <div class="absolute -inset-4 bg-gradient-to-r from-emerald-500 to-teal-500 rounded-3xl opacity-20 group-hover:opacity-30 transition-opacity duration-500 blur-xl"></div>
            <div class="relative bg-gradient-to-br from-emerald-50 to-teal-50 rounded-3xl p-8 border border-emerald-100">
                <div class="aspect-square rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-600 flex items-center justify-center shadow-inner">
                            <img
                src="{{ asset('images/tentang-toko.png') }}"
                alt="Logo Aquamerce"
                class="w-50 h-50 object-contain"
            >
                    <!-- <svg class="w-32 h-32 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10c.34 0 .68-.02 1.01-.06C10.9 20.7 10 18.37 10 16c0-3.31 2.69-6 6-6 2.37 0 4.7.9 5.94 2.99.04-.33.06-.67.06-1.01 0-5.52-4.48-10-10-10z"/>
                    </svg> -->
                </div>
                <div class="mt-6 flex justify-center gap-4">
                    <div class="bg-white rounded-xl p-4 shadow-lg border border-emerald-50 text-center min-w-[100px]">
                        <div class="text-2xl font-bold text-emerald-600">500+</div>
                        <div class="text-xs text-gray-500">Jenis Ikan</div>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-lg border border-emerald-50 text-center min-w-[100px]">
                        <div class="text-2xl font-bold text-teal-600">10K+</div>
                        <div class="text-xs text-gray-500">Pelanggan</div>
                    </div>
                    <div class="bg-white rounded-xl p-4 shadow-lg border border-emerald-50 text-center min-w-[100px]">
                        <div class="text-2xl font-bold text-teal-600">4.5</div>
                        <div class="text-xs text-gray-500">Rating</div>
                    </div>
                    <!-- <div class="bg-white rounded-xl p-4 shadow-lg border border-emerald-50 text-center min-w-[100px]">
                        <div class="text-2xl font-bold text-emerald-800">4.5</div>
                        <div class="text-xs text-gray-500">Rating</div>
                    </div> -->
                </div>
            </div>
        </div>
        
        <!-- Content -->
        <div>
            <h2 class="text-sm font-bold text-emerald-600 uppercase tracking-wider mb-2">Cerita Kami</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Membangun Ekosistem <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Ikan Hias Terbaik</span></h3>
            <div class="space-y-4 text-gray-600 leading-relaxed">
                <p>
                    Aquamerce adalah platform e-commerce khusus jual beli ikan hias dan cupang di Indonesia yang lahir pada 7 Juni 2026 sebagai Projek Akhir Semester Program Keahlian Pengembangan Perangkat Lunak dan Gim (PPLG) SMK Negeri 1 Bangsri tahun ajaran 2025/2026. Platform ini hadir karena banyak penjual ikan hias dan cupang lokal yang kesulitan menjangkau pasar lebih luas, sementara pembeli juga sulit menemukan produk berkualitas di satu tempat yang terpusat dan terpercaya.
                </p>
                <p>
                    Aquamerce menghubungkan pembeli dan penjual ikan hias serta cupang dalam satu platform yang lengkap, mulai dari katalog produk, keranjang belanja, pelacakan pesanan, hingga fitur chat langsung dengan penjual. Dengan tampilan yang responsif, Aquamerce dapat diakses dengan nyaman melalui komputer maupun telepon pintar tanpa perlu mengunduh aplikasi tambahan.
                </p>
                <p>
                    Aquamerce dibangun oleh Fahreza Dwi Nurfaizum, Muhammad Wibi Dwi Nur Aprilian, Mukhammad Shandy Ikhwan Maulana, dan Yefriko Ega Ferdianto — empat siswa PPLG SMK Negeri 1 Bangsri yang berkomitmen menghadirkan karya nyata berbasis teknologi yang bermanfaat bagi masyarakat.
                </p>
            </div>
            
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ url('/products') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-emerald-500/25">
                    Jelajahi Produk
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
                <!-- <a href="{{ url('/contact') }}" class="inline-flex items-center gap-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 px-6 py-3 rounded-xl font-semibold transition-all duration-300">
                    Hubungi Kami
                </a> -->
            </div>
        </div>
    </div>
</div>

<!-- Visi & Misi Section -->
<div class="max-w-7xl mx-auto px-4 py-20">
    <div class="text-center mb-16">
        <span class="text-emerald-600 font-semibold text-sm uppercase tracking-wider">Tentang Kami</span>
        <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mt-3">Visi & Misi Aquamerce</h2>
        <div class="w-20 h-1 bg-emerald-500 mx-auto mt-6 rounded-full"></div>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        
        {{-- Visi --}}
        <div class="bg-white rounded-2xl p-8 md:p-10 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-110 transition-transform duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-14 h-14 bg-emerald-100 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-bold text-slate-900 mb-4">Visi</h3>
                <p class="text-slate-600 leading-relaxed">
                    Menjadi platform e-commerce ikan hias terpercaya, terlengkap, dan terdepan
                    di Indonesia yang menghubungkan penjual lokal dengan pecinta ikan hias di seluruh
                    nusantara.
                </p>
            </div>
        </div>

        {{-- Misi --}}
        <div class="bg-white rounded-2xl p-8 md:p-10 shadow-lg border border-slate-100 hover:shadow-xl transition-shadow duration-300 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-32 h-32 bg-teal-50 rounded-full -translate-y-1/2 translate-x-1/2 group-hover:scale-110 transition-transform duration-500"></div>
            
            <div class="relative z-10">
                <div class="w-14 h-14 bg-teal-100 rounded-xl flex items-center justify-center mb-6">
                    <svg class="w-7 h-7 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                
                <h3 class="text-2xl font-bold text-slate-900 mb-4">Misi</h3>
                <ul class="space-y-3 text-slate-600">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">1</span>
                        <span>Membantu pembudidaya dan penjual ikan hias memasarkan produknya secara lebih luas melalui platform digital yang mudah digunakan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">2</span>
                        <span>Menyediakan marketplace terpercaya yang memudahkan pecinta ikan hias menemukan produk berkualitas dengan informasi dan harga yang transparan.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">3</span>
                        <span>Menghubungkan penjual dan pembeli dalam satu platform melalui fitur ulasan, penilaian, dan interaksi yang mendukung pertumbuhan komunitas ikan hias di Indonesia.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">4</span>
                        <span>Menghadirkan teknologi yang inovatif untuk mendukung perkembangan industri perikanan hias yang modern, aman, dan berkelanjutan.</span>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>

<!-- Values Section -->
<div class="bg-gradient-to-b from-emerald-50 to-white py-20">
    <div class="max-w-7xl mx-auto px-4">
        <div class="text-center mb-16">
            <h2 class="text-sm font-bold text-emerald-600 uppercase tracking-wider mb-2">Nilai-Nilai Kami</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-gray-900">Mengapa Memilih <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-600 to-teal-500">Aquamerce?</span></h3>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Value 1 -->
            <div class="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl border border-emerald-100 transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-600 transition-colors duration-300">
                    <svg class="w-8 h-8 text-emerald-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-3">Kualitas Terjamin</h4>
                <p class="text-gray-600 leading-relaxed">Setiap ikan melalui proses seleksi ketat dan pemeriksaan kesehatan menyeluruh sebelum tersedia untuk pelanggan.</p>
            </div>
            
            <!-- Value 2 -->
            <div class="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl border border-emerald-100 transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-teal-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-teal-500 transition-colors duration-300">
                    <svg class="w-8 h-8 text-teal-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"/>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-3">Pengiriman Aman</h4>
                <p class="text-gray-600 leading-relaxed">Sistem pengemasan khusus dengan oksigen dan suhu terkontrol memastikan ikan sampai dalam kondisi prima.</p>
            </div>
            
            <!-- Value 3 -->
            <div class="group bg-white rounded-2xl p-8 shadow-sm hover:shadow-xl border border-emerald-100 transition-all duration-500 hover:-translate-y-2">
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-emerald-500 transition-colors duration-300">
                    <svg class="w-8 h-8 text-emerald-600 group-hover:text-white transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <h4 class="text-xl font-bold text-gray-900 mb-3">Konsultasi Ahli</h4>
                <p class="text-gray-600 leading-relaxed">Tim profesional kami siap memberikan panduan perawatan dan rekomendasi terbaik untuk akuarium Anda.</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="max-w-7xl mx-auto px-4 py-20">
    <div class="relative rounded-3xl p-8 md:p-16 text-white overflow-hidden">
        {{-- Background Image --}}
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/bg-about.jpg') }}" 
                 alt="Background" 
                 class="w-full h-full object-cover">
            {{-- Overlay gelap agar teks tetap terbaca --}}
            <div class="absolute inset-0 bg-emerald-100/0"></div>
        </div>

        {{-- Decorative blur circles (opsional) --}}
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2 blur-3xl z-10"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2 blur-2xl z-10"></div>
        
        <div class="relative z-20 grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold mb-6">Siap Memulai Petualangan Akuarium Anda?</h2>
                <p class="text-emerald-100 text-lg leading-relaxed mb-8">
                    Bergabunglah dengan komunitas Aquamerce dan temukan koleksi ikan hias terbaik untuk mempercantik ruang Anda.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ url('/products') }}" class="bg-white text-emerald-600 px-8 py-4 rounded-xl font-bold hover:bg-emerald-50 transition-colors duration-300 shadow-lg">
                        Lihat Katalog
                    </a>
                    <!-- <a href="#" class="bg-emerald-700/50 backdrop-blur-sm text-white border border-white/30 px-8 py-4 rounded-xl font-bold hover:bg-emerald-700/70 transition-colors duration-300">
                        Pelajari Lebih Lanjut
                    </a> -->
                </div>
            </div>
            <!-- <div class="hidden md:flex justify-center">
                <div class="relative">
                    <div class="w-64 h-64 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/30">
                        <svg class="w-32 h-32 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-teal-400/30 rounded-full animate-bounce"></div>
                    <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-emerald-400/30 rounded-full animate-pulse"></div>
                </div>
            </div> -->
        </div>
    </div>
</div>

@endsection