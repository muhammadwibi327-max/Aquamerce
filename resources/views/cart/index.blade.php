@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-5">
        <a href="{{ url('/') }}" class="hover:text-emerald-700">Beranda</a>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-700 font-medium">Keranjang Belanja</span>
    </nav>

    {{-- Page Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
           <h1 class="text-2xl font-extrabold text-gray-900 flex items-center gap-2">

    <svg class="w-7 h-7 text-emerald-700 flex-shrink-0"
         fill="none"
         stroke="currentColor"
         viewBox="0 0 24 24">

        <path stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1 5h13m-10 0a1 1 0 100 2 1 1 0 000-2zm8 0a1 1 0 100 2 1 1 0 000-2"/>
    </svg>
    Keranjang Belanja
    @if($itemCount > 0)
        <span class="text-sm font-bold bg-emerald-50 border border-emerald-100 text-emerald-800 px-3 py-1 rounded-full">
            {{ $itemCount }} item
        </span>
    @endif
</h1>
            <p class="text-sm text-gray-400 mt-1">Periksa kembali pesananmu sebelum checkout</p>
        </div>
        <a href="{{ route('products.index') }}"
           class="text-sm text-emerald-700 font-semibold hover:text-emerald-800 flex items-center gap-1 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Lanjut Belanja
        </a>
    </div>

    {{-- ════════════════ CART ADA ISI ════════════════ --}}
    @if($cart && $cart->items->count() > 0)

    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- ══ KOLOM KIRI: DAFTAR ITEM ══ --}}
        <div class="flex-1 min-w-0 space-y-3">

            {{-- Loop setiap item di cart --}}
            @foreach($cart->items as $item)
            @php
                // Hitung harga aktif (diskon atau normal)
                $activePrice = $item->product->discount_price ?? $item->product->price;
                $itemTotal   = $activePrice * $item->quantity;
            @endphp

            <div class="bg-white border border-gray-100 rounded-2xl p-4 flex items-center gap-4 hover:border-gray-200 hover:shadow-sm transition-all duration-200">

                {{-- Thumbnail Produk --}}
                <a href="{{ route('products.show', $item->product->slug) }}"
                   class="w-20 h-20 rounded-xl overflow-hidden bg-gray-50 flex-shrink-0 block hover:opacity-80 transition-opacity">
                    @if($item->product->primaryImage)
                        <img src="{{ asset('storage/' . $item->product->primaryImage->image_path) }}"
                             alt="{{ $item->product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-200">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </a>

                {{-- Info Produk --}}
                <div class="flex-1 min-w-0">
                    <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider mb-1">
                        {{ $item->product->category->name ?? '—' }}
                    </p>
                    <a href="{{ route('products.show', $item->product->slug) }}"
                       class="font-semibold text-gray-900 text-sm hover:text-emerald-700 transition-colors line-clamp-2 block leading-snug">
                        {{ $item->product->name }}
                    </a>
                    <div class="flex items-center gap-2 mt-1.5 text-xs text-gray-500">
                        <span class="font-semibold text-gray-800">
                            Rp {{ number_format($activePrice, 0, ',', '.') }}
                        </span>
                        <span>/unit</span>
                        @if($item->product->hasDiscount())
                            <span class="text-gray-400 line-through">
                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </span>
                            <span class="text-red-500 font-semibold text-[10px]">
                                -{{ $item->product->discount_percent }}%
                            </span>
                        @endif
                    </div>
                    {{-- Indikator stok rendah --}}
                    @if($item->product->stock <= 5)
                        <p class="text-[10px] font-semibold text-amber-600 mt-1">
                            ⚡ Sisa {{ $item->product->stock }} unit di stok
                        </p>
                    @endif
                </div>

                {{-- ── Quantity Stepper ── --}}
                {{-- Setiap klik tombol langsung submit form ke controller --}}
                <div class="flex items-center gap-2 flex-shrink-0">
                    {{-- Tombol Kurang --}}
                    <form action="{{ route('cart.update', $item) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="quantity" value="{{ max(1, $item->quantity - 1) }}">
                        <button type="submit"
                                {{ $item->quantity <= 1 ? 'disabled' : '' }}
                                class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200
                                       flex items-center justify-center text-gray-600 font-bold
                                       hover:bg-gray-200 transition-colors
                                       disabled:opacity-40 disabled:cursor-not-allowed">
                            −
                        </button>
                    </form>

                    {{-- Angka Quantity --}}
                    <span class="w-8 text-center font-extrabold text-gray-900 text-sm select-none">
                        {{ $item->quantity }}
                    </span>

                    {{-- Tombol Tambah --}}
                    <form action="{{ route('cart.update', $item) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="quantity" value="{{ min($item->product->stock, $item->quantity + 1) }}">
                        <button type="submit"
                                {{ $item->quantity >= $item->product->stock ? 'disabled' : '' }}
                                class="w-8 h-8 rounded-full bg-gray-100 border border-gray-200
                                       flex items-center justify-center text-gray-600 font-bold
                                       hover:bg-gray-200 transition-colors
                                       disabled:opacity-40 disabled:cursor-not-allowed">
                            +
                        </button>
                    </form>
                </div>

                {{-- Subtotal Item --}}
                <div class="text-right flex-shrink-0 min-w-[108px]">
                    <p class="font-extrabold text-gray-900 text-sm">
                        Rp {{ number_format($itemTotal, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-gray-400 mt-0.5">
                        {{ $item->quantity }} × Rp {{ number_format($activePrice, 0, ',', '.') }}
                    </p>
                </div>

                {{-- Tombol Hapus --}}
                <form action="{{ route('cart.remove', $item) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-8 h-8 rounded-full flex items-center justify-center
                                   text-gray-300 hover:text-red-500 hover:bg-red-50
                                   transition-all duration-200 hover:scale-110 flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </form>
            </div>
            @endforeach

            {{-- Aksi Bawah --}}
            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('products.index') }}"
                   class="text-sm text-emerald-700 font-semibold hover:text-emerald-800 flex items-center gap-1.5 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    Lanjut Belanja
                </a>

                <form action="{{ route('cart.clear') }}" method="POST"
                      onsubmit="return confirm('Yakin ingin mengosongkan seluruh keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs text-gray-400 hover:text-red-500 transition-colors flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Kosongkan Keranjang
                    </button>
                </form>
            </div>
        </div>

        {{-- ══ KOLOM KANAN: RINGKASAN PESANAN ══ --}}
        <div class="w-full lg:w-72 flex-shrink-0">
            <div class="bg-white border border-gray-200 rounded-2xl p-5 sticky top-20">

                <h2 class="font-extrabold text-gray-900 text-base mb-5 pb-4 border-b border-gray-100">
                    Ringkasan Pesanan
                </h2>

                {{-- Baris subtotal --}}
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center text-gray-600">
                        <span>Subtotal ({{ $itemCount }} item)</span>
                        <span class="font-semibold text-gray-900">
                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center text-gray-600">
                        <span>Ongkos Kirim</span>
                        @if($shippingCost == 0)
                            <span class="font-bold text-emerald-600">GRATIS 🎉</span>
                        @else
                            <span class="font-semibold text-gray-900">
                                Rp {{ number_format($shippingCost, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Progress gratis ongkir --}}
                @if($shippingCost > 0)
                    <div class="bg-amber-50 border border-amber-100 rounded-xl p-3 mt-4">
                        <p class="text-xs text-amber-800 font-semibold">
                            🚚 Tambah Rp {{ number_format($remainingForFreeShip, 0, ',', '.') }} lagi untuk gratis ongkir!
                        </p>
                        @php
                            $progress = min(100, ($subtotal / $freeShipMin) * 100);
                        @endphp
                        <div class="mt-2 h-1.5 bg-amber-200 rounded-full overflow-hidden">
                            <div class="h-full bg-amber-500 rounded-full transition-all"
                                 style="width: {{ $progress }}%"></div>
                        </div>
                        <p class="text-[10px] text-amber-600 mt-1.5">
                            {{ round($progress) }}% menuju gratis ongkir
                        </p>
                    </div>
                @else
                    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-3 mt-4">
                        <p class="text-xs text-emerald-800 font-semibold">
                            🎉 Kamu mendapat gratis ongkir!
                        </p>
                    </div>
                @endif


                {{-- Garis Total --}}
                <div class="border-t border-gray-100 mt-4 pt-4 flex justify-between items-center">
                    <span class="font-extrabold text-gray-900">Total</span>
                    <span class="font-extrabold text-gray-900 text-lg">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>

                {{-- Tombol Checkout --}}
                {{-- (fitur checkout akan dibuat di Step 7) --}}
                {{-- BARU: Link ke halaman checkout sungguhan --}}
                    <a href="{{ route('checkout.index') }}"
                    class="mt-4 block w-full bg-emerald-700 text-white text-center
                            py-3.5 rounded-2xl font-bold text-sm
                            hover:bg-emerald-800 transition-all hover:-translate-y-0.5
                            shadow-sm hover:shadow-lg">
                        Lanjut ke Checkout →
                    </a>

                <p class="text-xs text-gray-400 text-center mt-3">
                     Transaksi aman & terenkripsi
                </p>

                                        {{-- Trust badges --}}
                <div class="grid grid-cols-3 gap-3 mt-6 pt-5 border-t border-gray-100">

                    {{-- Gratis Ongkir --}}
                    <div class="text-center group">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-cyan-50 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-6 h-6 text-cyan-600">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0m3 0h7.5m-7.5 0V6.75A2.25 2.25 0 0 1 10.5 4.5h4.879a2.25 2.25 0 0 1 1.59.659l2.872 2.872a2.25 2.25 0 0 1 .659 1.591v9.128m-3-1.5a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">
                            Gratis Ongkir
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            Min. Rp 100K
                        </p>
                    </div>

                    {{-- Transaksi Aman --}}
                    <div class="text-center group">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-emerald-50 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-6 h-6 text-emerald-600">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.5 10.5V6.75a4.5 4.5 0 0 0-9 0v3.75m-1.5 0h12a1.5 1.5 0 0 1 1.5 1.5v6A1.5 1.5 0 0 1 18 19.5H6A1.5 1.5 0 0 1 4.5 18v-6A1.5 1.5 0 0 1 6 10.5Z" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">
                            Transaksi Aman
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                            Pembayaran terjamin
                        </p>
                    </div>

                    {{-- Retur --}}
                    <div class="text-center group">
                        <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-50 flex items-center justify-center mb-2 group-hover:scale-105 transition">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.8"
                                stroke="currentColor"
                                class="w-6 h-6 text-amber-600">
                                <path stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.992 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865A8.25 8.25 0 0 1 17.834 6.165l3.181 3.182" />
                            </svg>
                        </div>
                        <p class="text-xs font-semibold text-gray-700">
                            Retur 7 Hari
                        </p>
                        <p class="text-[10px] text-gray-400 mt-0.5">
                             kualitas
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ════════════════ CART KOSONG ════════════════ --}}
    @else
<div class="bg-white border border-gray-200 rounded-2xl py-24 text-center">

    <div class="w-24 h-24 mx-auto mb-6 rounded-full bg-emerald-50 flex items-center justify-center">
        <svg class="w-12 h-12 text-emerald-600"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.2 6h12.4M9 19a1 1 0 100 2 1 1 0 000-2zm8 0a1 1 0 100 2 1 1 0 000-2z"/>
        </svg>
    </div>

    <h2 class="text-xl font-extrabold text-gray-900 mb-2">
        Keranjangmu Masih Kosong
    </h2>

    <p class="text-gray-500 text-sm mb-8 max-w-xs mx-auto">
        Belum ada produk yang dipilih. Temukan koleksi ikan hias berkualitas untuk melengkapi akuariummu.
    </p>

    <a href="{{ route('products.index') }}"
       class="inline-flex items-center gap-2 bg-emerald-700 text-white px-8 py-3.5 rounded-full font-bold hover:bg-emerald-800 transition-all hover:-translate-y-0.5 shadow-sm hover:shadow-md">

        <svg class="w-5 h-5"
             fill="none"
             stroke="currentColor"
             viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.2 6h12.4"/>
        </svg>

        Mulai Belanja
    </a>

</div>
    @endif

</div>

@endsection