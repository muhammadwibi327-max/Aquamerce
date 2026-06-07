<nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100 shadow-sm"
     x-data="{ mobileOpen: false }">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 gap-6">

            {{-- ===== LOGO ===== --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-10 h-10">
                                <span class="text-xl font-bold text-gray-900">
                    Aqua<span class="text-emerald-700">merce</span>
                </span>
            </a>

            {{-- ===== NAV LINKS (Desktop) ===== --}}
            <div class="hidden md:flex items-center gap-7">
                <a href="{{ url('/') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->is('/') ? 'text-emerald-700 font-semibold' : 'text-gray-600 hover:text-emerald-700' }}">
                    Beranda
                </a>
                <a href="{{ url('/products') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->is('products*') ? 'text-emerald-700 font-semibold' : 'text-gray-600 hover:text-emerald-700' }}">
                    Produk
                </a>
                {{-- MENU NAVBAR --}}
                <a href="{{ url('/about') }}"
                   class="text-sm font-medium transition-colors duration-200 {{ request()->is('about') ? 'text-emerald-700 font-semibold' : 'text-gray-600 hover:text-emerald-700' }}">
                    Tentang
                </a>
            </div>
            {{-- ===== SEARCH BAR (Desktop) ===== --}}
<form action="{{ route('products.index') }}"
      method="GET"
      class="hidden md:flex flex-1 max-w-sm">

    <div class="flex items-center w-full bg-gray-50 border border-gray-200 rounded-full px-4 py-2 gap-2 focus-within:border-emerald-400 focus-within:bg-white transition-all duration-200">

        <svg class="w-4 h-4 text-gray-400 flex-shrink-0"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
        </svg>

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari produk premium..."
            class="flex-1 bg-transparent border-none outline-none focus:ring-0 text-sm text-gray-700 placeholder:text-gray-400">
    </div>

</form>
            {{-- ===== ICON AREA ===== --}}
            <div class="flex items-center gap-1">
                
            {{-- Wishlist --}}
<a href="{{ url('/wishlist') }}"
   class="hidden md:flex w-10 h-10 items-center justify-center rounded-full text-gray-500 hover:text-emerald-700 hover:bg-gray-100 transition-all duration-200 relative">

    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1.8"
              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
    </svg>

    @if($wishlistCount > 0)
        <span
            class="absolute -top-1 -right-1
                   bg-pink-500 text-white
                   text-[10px] font-bold
                   min-w-[18px] h-[18px]
                   flex items-center justify-center
                   rounded-full">
            {{ $wishlistCount }}
        </span>
    @endif

</a>
                {{-- Cart --}}
                <a href="{{ url('/cart') }}"
                   class="hidden md:flex w-10 h-10 items-center justify-center rounded-full text-gray-500 hover:text-emerald-700 hover:bg-gray-100 transition-all duration-200 relative">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                        {{ $cartCount }}
                    </span>
                </a>

                {{-- User (login/register atau avatar) --}}
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open"
                                class="flex items-center gap-2 ml-1 p-1.5 rounded-full hover:bg-gray-100 transition-colors">
                            <div class="w-8 h-8 bg-emerald-100 rounded-full flex items-center justify-center">
                                <span class="text-emerald-700 font-bold text-sm">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>
                        </button>
                        {{-- Dropdown menu --}}
                        <div x-show="open"
                             @click.away="open = false"
                             x-transition:enter="transition ease-out duration-150"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100"
                             class="absolute right-0 top-12 w-52 bg-white rounded-2xl shadow-xl border border-gray-100 py-2 z-50">
                            <div class="px-4 py-2 border-b border-gray-50">
                                <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-400">{{ Auth::user()->email }}</p>
                            </div>
                           <a href="{{ url('/orders') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                Pesanan Saya
                            </a>
                            <div class="border-t border-gray-100 mt-1 pt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition-colors">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="hidden md:flex items-center gap-2 ml-2">
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-gray-600 px-4 py-2 rounded-full border border-gray-300 hover:border-emerald-500 hover:text-emerald-700 transition-all duration-200">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="text-sm font-semibold text-white bg-emerald-700 px-5 py-2 rounded-full hover:bg-emerald-800 transition-colors duration-200">
                            Daftar
                        </a>
                    </div>
                @endauth

                {{-- ===== HAMBURGER (Mobile) ===== --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="md:hidden w-10 h-10 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 transition-colors">
                    <svg x-show="!mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ===== MOBILE MENU ===== --}}
    <div x-show="mobileOpen"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="md:hidden border-t border-gray-100 bg-white px-4 py-4 space-y-1">

        {{-- Mobile Search --}}
        <div class="flex items-center bg-gray-50 border border-gray-200 rounded-full px-4 py-2.5 gap-2 mb-4">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" placeholder="Cari produk..." class="bg-transparent text-sm text-gray-700 outline-none w-full placeholder:text-gray-400">
        </div>

        <a href="{{ url('/') }}"       class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Beranda</a>
        <a href="{{ url('/products') }}" class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Produk</a>
        <a href="{{ url('/about') }}"  class="block px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-colors">Tentang</a>

        <div class="flex gap-3 pt-2 border-t border-gray-100 mt-2">
            <a href="{{ url('/wishlist') }}" class="flex items-center gap-1.5 px-3 py-2.5 text-sm text-gray-600"> Wishlist</a>
            <a href="{{ url('/cart') }}"    class="flex items-center gap-1.5 px-3 py-2.5 text-sm text-gray-600"> Cart (0)</a>
        </div>

        @guest
        <div class="flex gap-3 px-1 pt-2">
            <a href="{{ route('login') }}"    class="flex-1 text-center text-sm border border-gray-300 text-gray-700 px-4 py-2.5 rounded-full font-medium hover:border-emerald-500">Masuk</a>
            <a href="{{ route('register') }}" class="flex-1 text-center text-sm bg-emerald-700 text-white px-4 py-2.5 rounded-full font-semibold">Daftar</a>
        </div>
        @endguest
    </div>

</nav>