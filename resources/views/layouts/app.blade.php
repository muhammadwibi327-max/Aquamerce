<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
          content="@yield('meta_description', 'Aquamerce - Marketplace Premium Indonesia')">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Aquamerce') — Marketplace Premium</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS tambahan --}}
    @stack('styles')
</head>

<body class="bg-white text-gray-900 antialiased overflow-x-hidden">

        {{-- Announcement --}}
        <div class="bg-emerald-900 text-white h-10">

            <div class="whitespace-nowrap animate-marquee">

                <span class="mx-8 text-xs sm:text-sm">
                    🎉 Gratis ongkir untuk pembelian di atas Rp 100.000 ke seluruh Indonesia!
                </span>

                <a href="{{ route('products.index') }}"
                class="text-emerald-300 font-semibold hover:underline mx-8">
                    Belanja Sekarang →
                </a>

                {{-- Duplikat agar animasi terlihat mulus --}}
                <span class="mx-8 text-xs sm:text-sm">
                    🎉 Gratis ongkir untuk pembelian di atas Rp 100.000 ke seluruh Indonesia!
                </span>

                <a href="{{ route('products.index') }}"
                class="text-emerald-300 font-semibold hover:underline mx-8">
                    Belanja Sekarang →
                </a>

            </div>

</div>

    {{-- Navbar lama project --}}
    @include('partials.navbar')

    {{-- Flash Message --}}
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-emerald-100 border border-emerald-300
                        text-emerald-700 px-4 py-3 rounded-xl">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-300
                        text-red-700 px-4 py-3 rounded-xl">
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer lama project --}}
    @include('partials.footer')

    {{-- Script tambahan --}}
    @stack('scripts')
    
</body>
</html>