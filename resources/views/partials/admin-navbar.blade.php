<header class="h-14 bg-white border-b border-gray-200 sticky top-0 z-10 flex items-center justify-between px-6">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-400">
        <span>Admin</span>
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-800 font-semibold">@yield('breadcrumb', 'Dashboard')</span>
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3 text-sm text-gray-400">
        <span>Selamat datang,</span>
        <span class="font-semibold text-gray-700">{{ Auth::user()->name }}</span>
        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-600 to-emerald-400 flex items-center justify-center text-white text-xs font-bold">
            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
        </div>
    </div>
</header>