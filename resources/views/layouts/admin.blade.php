<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Aquamerce</title>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full bg-gray-50 text-gray-900 antialiased">

<div class="flex min-h-screen">

    {{-- Sidebar (dipanggil dari partials) --}}
    @include('partials.admin-sidebar')

    {{-- Main Area --}}
    <div class="flex-1 flex flex-col min-h-screen">

        {{-- Topbar --}}
        @include('partials.admin-navbar')

        {{-- Konten Halaman --}}
        <main class="flex-1 p-6 overflow-hidden">

            {{-- Flash: Sukses --}}
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200
                            text-emerald-800 rounded-2xl px-4 py-3 mb-5 text-sm">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Flash: Error --}}
            @if(session('error'))
                <div class="flex items-center gap-3 bg-red-50 border border-red-200
                            text-red-800 rounded-2xl px-4 py-3 mb-5 text-sm">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- Isi halaman --}}
            @yield('content')

        </main>
    </div>
</div>

<script src="https://unpkg.com/lucide@latest"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        lucide.createIcons();
    });
</script>

@stack('scripts')
</body>
</html>