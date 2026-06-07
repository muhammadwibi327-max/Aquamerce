{{--
    REUSABLE PRODUCT CARD COMPONENT
    Cara pakai:
    @include('partials.product-card', ['product' => $product])

    Variable yang dibutuhkan: $product (App\Models\Product)
    Relasi yang harus di-load: category, primaryImage
--}}

@php
    // ── Dummy rating (konsisten berdasarkan ID produk) ──
    $dummyRating  = round(4.0 + (($product->id * 7) % 10) / 10, 1); // 4.0 – 4.9
    $dummyReviews = 15 + ($product->id * 37) % 320;                  // 15 – 334
    $fullStars    = (int) floor($dummyRating);
    $hasHalfStar  = ($dummyRating - $fullStars) >= 0.5;
@endphp

<div class="bg-white border border-gray-100 rounded-2xl overflow-hidden
            group cursor-pointer
            hover:shadow-xl hover:-translate-y-1.5 hover:border-gray-200
            transition-all duration-300 ease-out">

    {{-- ═══ IMAGE AREA ═══ --}}
    <div class="relative aspect-square overflow-hidden bg-gray-50">

        {{-- Gambar produk atau placeholder --}}
        @if($product->primaryImage)
            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover
                        group-hover:scale-110 transition-transform duration-500 ease-out"
                 loading="lazy">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center
                        bg-gradient-to-br from-gray-50 to-gray-100
                        group-hover:from-emerald-50 group-hover:to-emerald-100
                        transition-all duration-300">
                <svg class="w-14 h-14 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="text-xs text-gray-300 mt-2">Belum ada foto</p>
            </div>
        @endif

        {{-- ── Badges (pojok kiri atas) ── --}}
        <div class="absolute top-2.5 left-2.5 flex flex-col gap-1.5 z-10">
            @if($product->hasDiscount())
                <span class="bg-red-500 text-white text-[10px] font-extrabold
                             px-2.5 py-0.5 rounded-full leading-5 shadow-sm">
                    -{{ $product->discount_percent }}%
                </span>
            @endif
            @if($product->is_featured)
                <span class="bg-emerald-600 text-white text-[10px] font-bold
                             px-2.5 py-0.5 rounded-full leading-5 shadow-sm">
                    ★ Unggulan
                </span>
            @endif
            @if($product->created_at->diffInDays() <= 7)
                <span class="bg-violet-600 text-white text-[10px] font-bold
                             px-2.5 py-0.5 rounded-full leading-5 shadow-sm">
                    Baru
                </span>
            @endif
        </div>


        {{-- ── Quick View Overlay (slide dari bawah saat hover) ── --}}
        <a href="{{ route('products.show', $product->slug) }}"
           class="absolute bottom-0 inset-x-0 z-10
                  bg-emerald-900/85 backdrop-blur-sm
                  text-white text-xs font-semibold text-center
                  py-2.5 tracking-wide
                  translate-y-full group-hover:translate-y-0
                  transition-transform duration-300 ease-out">
             Lihat Detail Produk
        </a>
    </div>

    {{-- ═══ CARD BODY ═══ --}}
    <div class="p-3.5 pb-4">

        {{-- Nama Kategori --}}
        <p class="text-[10px] font-bold uppercase tracking-widest text-emerald-700 mb-1.5">
            {{ $product->category->name ?? '—' }}
        </p>

        {{-- Nama Produk (max 2 baris) --}}
        <h3 class="text-sm font-bold text-gray-900 leading-snug line-clamp-2 h-10 mb-2.5">
            {{ $product->name }}
        </h3>

        {{-- ── Rating Bintang (dummy) ── --}}
        <div class="flex items-center gap-1.5 mb-3">
            <div class="flex text-amber-400 text-xs leading-none gap-px">
                @for($i = 1; $i <= 5; $i++)
                    @if($i <= $fullStars)
                        <span>★</span>
                    @elseif($i == $fullStars + 1 && $hasHalfStar)
                        <span>★</span>
                    @else
                        <span class="text-gray-200">★</span>
                    @endif
                @endfor
            </div>
            <span class="text-xs font-bold text-gray-700">{{ number_format($dummyRating, 1) }}</span>
            <span class="text-xs text-gray-400">({{ $dummyReviews }})</span>
        </div>

        {{-- ── Harga + Tombol Detail ── --}}
        <div class="flex items-end justify-between gap-2">
            <div class="min-w-0">
                @if($product->hasDiscount())
                    <p class="text-base font-extrabold text-gray-900 leading-tight">
                        Rp {{ number_format($product->discount_price, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-gray-400 line-through mt-0.5">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                @else
                    <p class="text-base font-extrabold text-gray-900">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>
                    <p class="text-[11px] text-transparent mt-0.5">—</p>
                    {{-- ↑ Baris transparan agar tinggi card konsisten --}}
                @endif
            </div>

            <a href="{{ route('products.show', $product->slug) }}"
               class="w-8 h-8 bg-emerald-700 rounded-full flex items-center justify-center flex-shrink-0
                      hover:bg-emerald-800 hover:scale-110
                      transition-all duration-200 shadow-sm hover:shadow-md">
                <svg class="w-3.5 h-3.5" fill="none" stroke="white" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        {{-- ── Indikator Stok ── --}}
        @if($product->stock > 0 && $product->stock <= 5)
            <p class="text-[11px] font-bold text-amber-600 mt-2 flex items-center gap-1">
                <span>⚡</span> Sisa {{ $product->stock }} unit lagi!
            </p>
        @elseif($product->stock == 0)
            <p class="text-[11px] font-bold text-red-500 mt-2">Stok habis</p>
        @endif
    </div>
</div>