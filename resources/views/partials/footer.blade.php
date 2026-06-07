<footer class="bg-gray-900 text-gray-400 mt-auto">

    {{-- ===== MAIN FOOTER ===== --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

            {{-- Brand --}}
            <div class="lg:col-span-1">
<a href="{{ url('/') }}" class="flex items-center gap-3 mb-5">

<div class="w-14 h-14 flex-shrink-0">
    <img
        src="{{ asset('images/logo1.png') }}"
        alt="Aquamerce Logo"
        class="w-full h-full object-contain">
</div>

    <span class="text-xl font-bold text-white">
        Aqua<span class="text-emerald-400">merce</span>
    </span>

</a>
                <p class="text-sm text-gray-500 leading-relaxed mb-6">
                    Marketplace premium dengan pengalaman belanja terbaik. Produk berkualitas, harga transparan, pengiriman terpercaya.
                </p>
                <div class="flex gap-3">
                    <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-700 transition-colors">
                        <svg class="w-4 h-4 fill-gray-400" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-700 transition-colors">
                        <svg class="w-4 h-4 fill-gray-400" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-emerald-700 transition-colors">
                        <svg class="w-4 h-4 fill-gray-400" viewBox="0 0 24 24"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Belanja --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-5">Belanja</h3>
                <ul class="space-y-3">
                    <li><a href="{{ url('/products') }}"            class="text-sm hover:text-emerald-400 transition-colors">Semua Produk</a></li>
                    <li><a href="{{ url('/categories') }}"          class="text-sm hover:text-emerald-400 transition-colors">Kategori</a></li>
                    <li><a href="{{ url('/products?featured=1') }}" class="text-sm hover:text-emerald-400 transition-colors">Produk Unggulan</a></li>
                    <li><a href="{{ url('/products?sale=1') }}"     class="text-sm hover:text-emerald-400 transition-colors">Promo & Diskon</a></li>
                    <li><a href="{{ url('/products?new=1') }}"      class="text-sm hover:text-emerald-400 transition-colors">Produk Terbaru</a></li>
                </ul>
            </div>

            {{-- Perusahaan --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-5">Perusahaan</h3>
                <ul class="space-y-3">
                    <li><a href="{{ url('/about') }}"   class="text-sm hover:text-emerald-400 transition-colors">Tentang Kami</a></li>
                     <li><a href="{{ route('faq') }}"   class="text-sm hover:text-emerald-400 transition-colors">FAQ</a></li>
                     <li><a href="{{ url('/testimonials') }}"      class="text-sm hover:text-emerald-400 transition-colors">Testimoni</a></li>
                </ul>
            </div>

            {{-- Bantuan --}}
            <div>
                <h3 class="text-white font-semibold text-sm mb-5">Bantuan</h3>
                <ul class="space-y-3">
                    <li><a href="{{ url('/orders') }}" class="text-sm hover:text-emerald-400 transition-colors">Info Pemesanan</a></li>
                   <li><a href="{{ route('returns') }}"class="text-sm hover:text-emerald-400 transition-colors"> Retur & Refund</a></li>
                    <li>
                        <a href="mailto:hello@aquamerce.id"
                        class="text-sm hover:text-emerald-400 transition-colors flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-5 h-5 text-emerald-400">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25H4.5a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5H4.5A2.25 2.25 0 0 0 2.25 6.75m19.5 0-8.689 5.793a1.875 1.875 0 0 1-2.122 0L2.25 6.75"/>
                            </svg>
                            <span>hello@aquamerce.id</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://wa.me/6281234567890"
                        class="text-sm hover:text-emerald-400 transition-colors flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-5 h-5 text-emerald-400">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.25 6.75A2.25 2.25 0 0 1 4.5 4.5h15A2.25 2.25 0 0 1 21.75 6.75v10.5A2.25 2.25 0 0 1 19.5 19.5h-15A2.25 2.25 0 0 1 2.25 17.25V6.75Zm6.75 2.25h6m-6 3h6m-6 3h3"/>
                            </svg>
                            <span>+62 812-3456-7890</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    {{-- ===== BOTTOM BAR ===== --}}
    <div class="border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-gray-600">© {{ date('Y') }} Aquamerce.</p>
        </div>
    </div>

</footer>