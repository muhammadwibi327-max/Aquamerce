<aside class="w-56 bg-[#0a1f14] flex flex-col sticky top-0 h-screen overflow-y-auto shrink-0">

    {{-- ── LOGO ── --}}
<div class="flex items-center gap-3 px-4 py-5 border-b border-white/[.07] flex-shrink-0">

<div class="w-10 h-10 rounded-xl overflow-hidden bg-white flex items-center justify-center flex-shrink-0">
    <img
        src="{{ asset('images/logo.png') }}"
        alt="Logo"
        class="w-full h-full object-cover">
</div>

    <span class="text-[16px] font-extrabold text-white tracking-tight">
        Aqua<span class="text-emerald-400">merce</span>
    </span>

    <span class="ml-auto text-[8px] font-bold bg-emerald-800 text-emerald-300 px-2 py-0.5 rounded uppercase tracking-wide">
        Admin
    </span>

</div>

{{-- ── NAVIGASI ── --}}
<nav class="flex-1 p-2 pt-3">

    <p class="text-[9px] font-bold uppercase tracking-widest text-white/25 px-3 mb-2">
        Menu Utama
    </p>

    {{-- Dashboard --}}
    <a href="{{ route('admin.dashboard') }}"
       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-medium mb-0.5 transition-all duration-150 relative
              {{ request()->routeIs('admin.dashboard') ? 'bg-emerald-900/40 text-emerald-400 font-semibold' : 'text-white/50 hover:text-white/85 hover:bg-white/[.05]' }}">

        @if(request()->routeIs('admin.dashboard'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-emerald-400 rounded-r"></div>
        @endif

        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>

        <span>Dashboard</span>
    </a>

        {{-- Kategori --}}
    <a href="{{ route('admin.categories.index') }}"
       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-medium mb-0.5 transition-all duration-150 relative
              {{ request()->routeIs('admin.categories.*') ? 'bg-emerald-900/40 text-emerald-400 font-semibold' : 'text-white/50 hover:text-white/85 hover:bg-white/[.05]' }}">

        @if(request()->routeIs('admin.categories.*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-emerald-400 rounded-r"></div>
        @endif

        <i data-lucide="layers-3" class="w-4 h-4"></i>

        <span>Kategori</span>
    </a>

    {{-- Produk --}}
    <a href="{{ route('admin.products.index') }}"
       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-medium mb-0.5 transition-all duration-150 relative
              {{ request()->routeIs('admin.products.*') ? 'bg-emerald-900/40 text-emerald-400 font-semibold' : 'text-white/50 hover:text-white/85 hover:bg-white/[.05]' }}">

        @if(request()->routeIs('admin.products.*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-emerald-400 rounded-r"></div>
        @endif

        <i data-lucide="package" class="w-4 h-4"></i>

        <span>Produk</span>
    </a>

    {{-- Pesanan --}}
    @php
        $pendingCount = \App\Models\Order::where('status', 'pending')->count();
    @endphp

    <a href="{{ route('admin.orders.index') }}"
       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-medium mb-0.5 transition-all duration-150 relative
              {{ request()->routeIs('admin.orders.*') ? 'bg-emerald-900/40 text-emerald-400 font-semibold' : 'text-white/50 hover:text-white/85 hover:bg-white/[.05]' }}">

        @if(request()->routeIs('admin.orders.*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-emerald-400 rounded-r"></div>
        @endif

        <i data-lucide="shopping-cart" class="w-4 h-4"></i>

        <span>Pesanan</span>

        @if($pendingCount > 0)
            <span class="ml-auto bg-red-500 text-white text-[9px] font-bold px-2 py-0.5 rounded-full min-w-[18px] text-center">
                {{ $pendingCount }}
            </span>
        @endif
    </a>

    {{-- Testimonial --}}
    <a href="{{ route('admin.testimonials.index') }}"
       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-medium mb-0.5 transition-all duration-150 relative
              {{ request()->routeIs('admin.testimonials.*') ? 'bg-emerald-900/40 text-emerald-400 font-semibold' : 'text-white/50 hover:text-white/85 hover:bg-white/[.05]' }}">

        @if(request()->routeIs('admin.testimonials.*'))
            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-0.5 h-5 bg-emerald-400 rounded-r"></div>
        @endif

        <i data-lucide="message-square" class="w-4 h-4"></i>

        <span>Testimonial</span>
    </a>


    <div class="border-t border-white/[.06] my-3"></div>

    <p class="text-[9px] font-bold uppercase tracking-widest text-white/25 px-3 mb-2">
        Lainnya
    </p>

    {{-- Website --}}
    <a href="{{ url('/') }}"
       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-[13px] font-medium mb-0.5 text-white/50 hover:text-white/85 hover:bg-white/[.05] transition-all">

        <i data-lucide="globe" class="w-4 h-4"></i>

        <span>Ke Website</span>
    </a>

</nav>

{{-- Lucide Icons --}}
<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>

    {{-- ── USER INFO + LOGOUT ── --}}
    <div class="border-t border-white/[.06] p-3">
        <div class="flex items-center gap-2.5 p-2 rounded-xl hover:bg-white/[.05] transition-colors">
            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-600 to-emerald-400 flex items-center justify-center
                        text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-xs font-semibold text-white/85 truncate">{{ Auth::user()->name }}</p>
                <p class="text-[10px] text-white/30 truncate">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar" class="text-white/30 hover:text-red-400 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>