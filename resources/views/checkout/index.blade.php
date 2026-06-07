@extends('layouts.app')

@section('title', 'Checkout')

@section('content')

{{-- Alpine.js untuk preview pesan WA dinamis --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
     x-data="{
        buyerName: '{{ old('buyer_name', auth()->user()->name) }}',
        buyerPhone: '{{ old('buyer_phone') }}',
        address: '{{ old('shipping_address') }}',
        notes: '{{ old('notes') }}',
        showWaPreview: true,

        get waPreview() {
            let msg = 'Halo Admin Aquamerce! 👋\n\n';
            msg += 'Saya ingin konfirmasi pesanan:\n\n';
            msg += '📋 No. Order: [auto-generate]\n';
            msg += '👤 Nama: ' + (this.buyerName || '...') + '\n';
            msg += '📱 No. WA: 0' + (this.buyerPhone || '...') + '\n\n';
            msg += '🛒 Detail Pesanan:\n';
            @foreach($cart->items as $item)
            @php
                $ap = $item->product->discount_price ?? $item->product->price;
                $it = number_format($ap * $item->quantity, 0, ',', '.');
            @endphp
            msg += '• {{ addslashes($item->product->name) }} × {{ $item->quantity }} = Rp {{ $it }}\n';
            @endforeach
            msg += '\n💰 Subtotal: Rp {{ number_format($subtotal, 0, ',', '.') }}\n';
            @if($shippingCost == 0)
            msg += '🚚 Ongkir: GRATIS ✅\n';
            @else
            msg += '🚚 Ongkir: Rp {{ number_format($shippingCost, 0, ',', '.') }}\n';
            @endif
            msg += '✅ Total: Rp {{ number_format($total, 0, ',', '.') }}\n\n';
            msg += '📍 Alamat:\n' + (this.address || '...') + '\n';
            if (this.notes) { msg += '\n📝 Catatan:\n' + this.notes + '\n'; }
            msg += '\nTerima kasih! 🙏';
            return msg;
        }
     }">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-5">
        <a href="{{ url('/') }}" class="hover:text-emerald-700">Beranda</a>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('cart.index') }}" class="hover:text-emerald-700">Keranjang</a>
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-700 font-medium">Checkout</span>
    </nav>

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-extrabold text-gray-900">Checkout</h1>
        <p class="text-sm text-gray-400 mt-1">Isi data pengiriman, lalu konfirmasi via WhatsApp</p>
    </div>

    {{-- Step Indicator --}}
    <div class="flex items-center gap-2 mb-7">
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-xs font-bold">✓</div>
            <span class="text-sm text-emerald-700 font-semibold">Keranjang</span>
        </div>
        <div class="flex-1 h-0.5 bg-emerald-200 max-w-16"></div>
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 bg-emerald-700 text-white rounded-full flex items-center justify-center text-xs font-bold">2</div>
            <span class="text-sm text-gray-900 font-semibold">Checkout</span>
        </div>
        <div class="flex-1 h-0.5 bg-gray-200 max-w-16"></div>
        <div class="flex items-center gap-2">
            <div class="w-7 h-7 bg-gray-100 text-gray-400 rounded-full flex items-center justify-center text-xs font-bold">3</div>
            <span class="text-sm text-gray-400">Konfirmasi</span>
        </div>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
@if(request()->routeIs('checkout.direct'))
    <input type="hidden"
       name="direct_product_id"
       value="{{ $cart->items->first()->product->id }}">

    <input type="hidden"
       name="direct_quantity"
       value="{{ $cart->items->first()->quantity }}">
@endif
     @csrf

     <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- ═══════════ KOLOM FORM ═══════════ --}}
        <div class="flex-1 min-w-0 space-y-4">

            {{-- Card: Data Pemesan --}}
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">

                    <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-emerald-700"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zm4.5 13.5a8.25 8.25 0 10-16.5 0"/>

                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-gray-900 text-sm">
                            Data Pemesan
                        </h2>

                        <p class="text-xs text-gray-400">
                            Info ini akan dikirim ke admin via WhatsApp
                        </p>
                    </div>

                </div>

                <div class="p-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        {{-- Nama --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   name="buyer_name"
                                   x-model="buyerName"
                                   value="{{ old('buyer_name', auth()->user()->name) }}"
                                   placeholder="Nama lengkap kamu"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 outline-none
                                          focus:border-emerald-400 focus:ring-2 focus:ring-emerald-50 transition-all
                                          @error('buyer_name') border-red-400 bg-red-50 @enderror">
                            @error('buyer_name')
                                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                    <span>⚠</span> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Nomor WA --}}
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                Nomor WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <div class="flex items-stretch border border-gray-200 rounded-xl overflow-hidden
                                        focus-within:border-emerald-400 focus-within:ring-2 focus-within:ring-emerald-50 transition-all
                                        @error('buyer_phone') border-red-400 @enderror">
                                <span class="bg-green-50 text-green-700 font-bold text-xs px-3 flex items-center gap-1.5 border-r border-gray-200 whitespace-nowrap">
                                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                    </svg>
                                    +62
                                </span>
                                <input type="tel"
                                       name="buyer_phone"
                                       x-model="buyerPhone"
                                       value="{{ old('buyer_phone') }}"
                                       placeholder="8123456789"
                                       class="flex-1 px-3 py-2.5 text-sm text-gray-700 outline-none bg-white">
                            </div>
                            <p class="text-gray-400 text-xs mt-1.5">Tanpa angka 0 di depan. Contoh: 8123456789</p>
                            @error('buyer_phone')
                                <p class="text-red-500 text-xs mt-1 flex items-center gap-1">⚠ {{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

{{-- Card: Alamat Pengiriman --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">

        <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">

            <svg class="w-4 h-4 text-blue-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>

            </svg>

        </div>

        <div>
            <h2 class="font-bold text-gray-900 text-sm">
                Alamat Pengiriman
            </h2>

            <p class="text-xs text-gray-400">
                Tulis selengkap mungkin agar paket tepat sasaran
            </p>
        </div>

    </div>

    <div class="p-5">
        <div>
            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                Alamat Lengkap <span class="text-red-500">*</span>
            </label>

            <textarea name="shipping_address"
                      x-model="address"
                      rows="4"
                      placeholder="Contoh:&#10;Jl. Mawar No. 10, RT 01/RW 02&#10;Kel. Kebayoran Lama, Kec. Kebayoran&#10;Jakarta Selatan 12240"
                      class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none
                             focus:border-emerald-400 focus:ring-2 focus:ring-emerald-50 transition-all resize-none
                             @error('shipping_address') border-red-400 bg-red-50 @enderror">{{ old('shipping_address') }}</textarea>

            @error('shipping_address')
                <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                    ⚠ {{ $message }}
                </p>
            @enderror

            <p class="text-gray-400 text-xs mt-1.5">
                Sertakan: nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, dan kode pos
            </p>

        </div>
    </div>
</div>

{{-- Card: Catatan --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">

        <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center flex-shrink-0">

            <svg class="w-4 h-4 text-amber-600"
                 fill="none"
                 stroke="currentColor"
                 viewBox="0 0 24 24">

                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897L16.862 4.487z"/>

            </svg>

        </div>

        <div>
            <h2 class="font-bold text-gray-900 text-sm">
                Catatan Pesanan
            </h2>

            <p class="text-xs text-gray-400">
                Opsional — permintaan khusus untuk admin
            </p>
        </div>

    </div>

    <div class="p-5">

        <textarea name="notes"
                  x-model="notes"
                  rows="3"
                  placeholder="Contoh: Mohon packing aman dan tambah bubble wrap. Hindari terkena sinar matahari langsung."
                  class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm text-gray-700 outline-none
                         focus:border-emerald-400 focus:ring-2 focus:ring-emerald-50 transition-all resize-none">{{ old('notes') }}</textarea>

    </div>
</div>

            {{-- Preview Pesan WhatsApp (dinamis dengan Alpine.js) --}}
            <div class="bg-green-50 border border-green-200 rounded-2xl overflow-hidden">
                <div class="flex items-center justify-between px-4 py-3 bg-[#128C7E] cursor-pointer"
                     @click="showWaPreview = !showWaPreview">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        <span class="text-white text-sm font-semibold">Preview Pesan WhatsApp ke Admin</span>
                        <span class="text-green-200 text-xs">(update otomatis)</span>
                    </div>
                    <span class="text-white/80 text-xs" x-text="showWaPreview ? '▲ Sembunyikan' : '▼ Tampilkan'"></span>
                </div>
                <div x-show="showWaPreview" x-transition class="p-4">
                    <div class="bg-[#dcf8c6] rounded-2xl rounded-tl-none p-4 max-w-sm">
                        <pre class="text-xs text-gray-800 leading-relaxed whitespace-pre-wrap font-sans" x-text="waPreview"></pre>
                        <div class="flex items-center justify-end gap-1 mt-2">
                            <span class="text-[10px] text-gray-400">✓✓ Terkirim</span>
                        </div>
                    </div>
                    <p class="text-xs text-green-700 mt-2 font-medium">
                         Pesan ini akan otomatis muncul saat WhatsApp terbuka. Tinggal klik Kirim!
                    </p>
                </div>
            </div>

        </div>

        {{-- ═══════════ KOLOM RINGKASAN ═══════════ --}}
        <div class="w-full lg:w-80 flex-shrink-0">
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm sticky top-20">

                <div class="px-5 py-4 border-b border-gray-100">
                    <h2 class="font-extrabold text-gray-900 text-sm"> Ringkasan Pesanan</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $itemCount }} item</p>
                </div>

                {{-- List Produk --}}
                <div class="px-5 py-3 space-y-3 border-b border-gray-100 max-h-64 overflow-y-auto">
                    @foreach($cart->items as $item)
                    @php
                        $activePrice = $item->product->discount_price ?? $item->product->price;
                        $itemTotal   = $activePrice * $item->quantity;
                    @endphp
                    <div class="flex items-center gap-3">
                        {{-- Thumbnail --}}
                        <div class="w-11 h-11 rounded-xl bg-gray-50 overflow-hidden flex-shrink-0 border border-gray-100">
                            @if($item->product->primaryImage)
                                <img src="{{ asset('storage/'.$item->product->primaryImage->image_path) }}"
                                     class="w-full h-full object-cover" alt="">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-200 text-lg">📦</div>
                            @endif
                        </div>
                        {{-- Info --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-gray-800 truncate">{{ $item->product->name }}</p>
                            <p class="text-[10px] text-gray-400">{{ $item->quantity }} × Rp {{ number_format($activePrice, 0, ',', '.') }}</p>
                        </div>
                        {{-- Total per item --}}
                        <p class="text-xs font-bold text-gray-900 flex-shrink-0">
                            Rp {{ number_format($itemTotal, 0, ',', '.') }}
                        </p>
                    </div>
                    @endforeach
                </div>

                {{-- Pricing --}}
                <div class="px-5 py-4 space-y-2.5 border-b border-gray-100 text-sm">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        @if($shippingCost == 0)
                            <span class="font-bold text-emerald-600">GRATIS</span>
                        @else
                            <span class="font-semibold">Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                        @endif
                    </div>

                    {{-- Progress gratis ongkir --}}
                    @if($shippingCost > 0)
                        @php $progress = min(100, ($subtotal / $freeShipMin) * 100); @endphp
                        <div class="bg-amber-50 border border-amber-100 rounded-xl p-2.5">
                            <p class="text-xs text-amber-800 font-medium">
                                🚚 Tambah Rp {{ number_format($freeShipMin - $subtotal, 0, ',', '.') }} lagi → gratis ongkir!
                            </p>
                            <div class="mt-1.5 h-1.5 bg-amber-200 rounded-full overflow-hidden">
                                <div class="h-full bg-amber-500 rounded-full" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>
                    @else
                        <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-2.5">
                            <p class="text-xs text-emerald-700 font-semibold"> Kamu mendapat gratis ongkir!</p>
                        </div>
                    @endif

                    <div class="flex justify-between text-base font-extrabold text-gray-900 pt-1 border-t border-gray-100">
                        <span>Total</span>
                        <span>Rp {{ number_format($subtotal + $shippingCost, 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Tombol Checkout WA --}}
                <div class="p-5">
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2.5
                                   bg-[#25D366] hover:bg-[#128C7E] text-white
                                   py-3.5 rounded-2xl font-extrabold text-sm
                                   transition-all duration-200 hover:-translate-y-0.5
                                   shadow-sm hover:shadow-lg active:translate-y-0">
                        <svg class="w-5 h-5 flex-shrink-0" fill="white" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Pesan Sekarang via WhatsApp
                    </button>
                    <p class="text-xs text-gray-400 text-center mt-2.5 leading-relaxed">
                        Pesanan tersimpan ke database → kamu diarahkan ke WhatsApp admin untuk konfirmasi
                    </p>

                        {{-- Trust badges --}}
                        <div class="grid grid-cols-3 gap-2 mt-4 pt-3 border-t border-gray-100">

                            {{-- Tersimpan --}}
                            <div class="text-center">
                                <div class="flex justify-center">
                                    <svg class="w-5 h-5 text-emerald-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1">
                                    Tersimpan
                                </p>
                            </div>

                            {{-- Aman --}}
                            <div class="text-center">
                                <div class="flex justify-center">
                                    <svg class="w-5 h-5 text-blue-600"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 3l7 4v5c0 5-3.5 8-7 9-3.5-1-7-4-7-9V7l7-4z"/>
                                    </svg>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1">
                                    Aman
                                </p>
                            </div>

                            {{-- Cepat --}}
                            <div class="text-center">
                                <div class="flex justify-center">
                                    <svg class="w-5 h-5 text-amber-500"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 3L4 14h6l-1 7 9-11h-6l1-7z"/>
                                    </svg>
                                </div>
                                <p class="text-[10px] text-gray-400 mt-1">
                                    Cepat
                                </p>
                            </div>

                        </div>
                </div>
            </div>
        </div>
    </div>

    </form>
</div>

@endsection