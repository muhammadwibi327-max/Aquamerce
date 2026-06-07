@extends('layouts.admin')

@section('title', 'Detail Pesanan #' . $order->order_number)
@section('breadcrumb')
    <a href="{{ route('admin.orders.index') }}" class="text-gray-400 hover:text-gray-700">Pesanan</a>
    <svg class="w-3 h-3 text-gray-300 mx-1 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
    <span>{{ $order->order_number }}</span>
@endsection

@section('content')

{{-- Header --}}
<div class="flex items-start justify-between mb-5">
    <div>
        <h1 class="text-xl font-extrabold text-gray-900 flex items-center gap-2">
            Detail Pesanan
            <span class="font-mono text-lg font-bold text-emerald-700">{{ $order->order_number }}</span>
        </h1>
        <p class="text-sm text-gray-400 mt-1">{{ $order->created_at->format('d F Y, H:i') }} WIB • via WhatsApp</p>
    </div>
    <a href="{{ route('admin.orders.index') }}"
       class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-600 px-4 py-2 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
        ← Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- ── KOLOM KIRI (2/3) ── --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Info Order --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <i data-lucide="info" class="w-4 h-4 text-emerald-600"></i>
                <h2 class="font-bold text-gray-900 text-sm">Informasi Pesanan</h2>
            </div>
            <div class="p-5 grid grid-cols-2 gap-x-8 gap-y-3 text-sm">
                <div><p class="text-gray-400 text-xs mb-0.5">No. Order</p><p class="font-bold text-gray-900 font-mono">{{ $order->order_number }}</p></div>
                <div><p class="text-gray-400 text-xs mb-0.5">Tanggal Order</p><p class="font-semibold text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p></div>
                <div><p class="text-gray-400 text-xs mb-0.5">Metode</p><p class="font-semibold text-gray-900">{{ ucfirst($order->payment_method) }}</p></div>
                <div>
                    <p class="text-gray-400 text-xs mb-0.5">Status Bayar</p>
                    <span class="{{ $order->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}
                                 text-xs font-bold px-2.5 py-1 rounded-full border inline-block">
                        {{ $order->payment_status === 'paid' ? ' Sudah Dibayar' : ' Belum Dibayar' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Data Pembeli --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <i data-lucide="user-round" class="w-4 h-4 text-emerald-600"></i>
                <h2 class="font-semibold text-gray-900 text-sm">
                    Data Pembeli
                </h2>
            </div>
            <div class="p-5 grid grid-cols-2 gap-x-8 gap-y-3 text-sm">
                <div><p class="text-gray-400 text-xs mb-0.5">Nama Lengkap</p><p class="font-semibold text-gray-900">{{ $order->user->name ?? '—' }}</p></div>
                <div><p class="text-gray-400 text-xs mb-0.5">Email</p><p class="font-semibold text-gray-900">{{ $order->user->email ?? '—' }}</p></div>
            </div>
        </div>

        {{-- Alamat Pengiriman --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <i data-lucide="map-pin" class="w-4 h-4 text-emerald-600"></i>
                <h2 class="font-bold text-gray-900 text-sm">Alamat Pengiriman</h2>
            </div>
            <div class="p-5">
                <p class="text-sm text-gray-700 leading-relaxed">{{ $order->shipping_address }}</p>
                @if($order->notes)
                    <div class="mt-3 bg-amber-50 border border-amber-100 rounded-xl px-4 py-3">
                        <p class="text-xs font-bold text-amber-800 mb-1"> Catatan Pembeli:</p>
                        <p class="text-sm text-amber-700">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Daftar Produk --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <i data-lucide="package" class="w-4 h-4 text-emerald-600"></i>
                <h2 class="font-bold text-gray-900 text-sm">Daftar Produk yang Dibeli</h2>
            </div>
            <table class="w-full">
                <thead>
                    <tr class="bg-gray-50 border-b border-gray-100">
                        <th class="px-5 py-3 text-left text-[10px] font-bold text-gray-400 uppercase tracking-wider">Produk</th>
                        <th class="px-5 py-3 text-right text-[10px] font-bold text-gray-400 uppercase tracking-wider">Harga</th>
                        <th class="px-5 py-3 text-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">Qty</th>
                        <th class="px-5 py-3 text-right text-[10px] font-bold text-gray-400 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-gray-100 flex-shrink-0 overflow-hidden">
                                        @if($item->product && $item->product->primaryImage)
                                            <img src="{{ asset('storage/'.$item->product->primaryImage->image_path) }}"
                                                 class="w-full h-full object-cover" alt="">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-300 text-lg">📦</div>
                                        @endif
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 text-sm">{{ $item->product_name }}</p>
                                        <p class="text-[10px] text-gray-400">{{ $item->product->category->name ?? '—' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-sm text-right text-gray-700">
                                Rp {{ number_format($item->price, 0, ',', '.') }}
                            </td>
                            <td class="px-5 py-3.5 text-sm text-center font-bold text-gray-900">
                                {{ $item->quantity }}
                            </td>
                            <td class="px-5 py-3.5 text-sm text-right font-bold text-gray-900">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{-- Pricing summary --}}
            <div class="px-5 py-4 border-t border-gray-100 space-y-2 bg-gray-50">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Ongkos Kirim</span>
                    @if($order->shipping_cost == 0)
                        <span class="font-semibold text-emerald-600">GRATIS</span>
                    @else
                        <span class="font-semibold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                    @endif
                </div>
                <div class="flex justify-between text-base font-extrabold text-gray-900 pt-2 border-t border-gray-200">
                    <span>Total</span>
                    <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- ── KOLOM KANAN (1/3) ── --}}
    <div class="space-y-4">

{{-- ── UPDATE STATUS PESANAN ── --}}
<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
        <i data-lucide="refresh-cw" class="w-4 h-4 text-emerald-600"></i>
        <h2 class="font-semibold text-gray-900 text-sm">
            Update Status Pesanan
        </h2>
    </div>

    <div class="p-5">

        <p class="text-xs text-gray-500 mb-2">
            Status saat ini
        </p>

        <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border text-sm font-semibold mb-4 {{ $order->status_class }}">
            <i data-lucide="package" class="w-4 h-4"></i>
            {{ $order->status_label }}
        </span>

        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
            @csrf
            @method('PATCH')

            <label class="block text-xs text-gray-500 mb-2">
                Ubah Status
            </label>

            <select
                name="status"
                class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-700 bg-white
                       focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 outline-none transition-all mb-3">

                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="diproses" {{ $order->status === 'diproses' ? 'selected' : '' }}>
                    Sedang Diproses
                </option>

                <option value="dikemas" {{ $order->status === 'dikemas' ? 'selected' : '' }}>
                    Sedang Dikemas
                </option>

                <option value="dikirim" {{ $order->status === 'dikirim' ? 'selected' : '' }}>
                    Dalam Pengiriman
                </option>

                <option value="selesai" {{ $order->status === 'selesai' ? 'selected' : '' }}>
                    Selesai
                </option>

                <option value="dibatalkan" {{ $order->status === 'dibatalkan' ? 'selected' : '' }}>
                    Dibatalkan
                </option>

            </select>

            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2
                       bg-emerald-700 text-white py-2.5 rounded-xl text-sm font-semibold
                       hover:bg-emerald-800 transition-colors">

                <i data-lucide="save" class="w-4 h-4"></i>
                Simpan Perubahan
            </button>

            <p class="text-[11px] text-gray-400 text-center mt-3">
                Perubahan status akan langsung terlihat oleh pelanggan.
            </p>

        </form>

    </div>
</div>

        {{-- Chat Pembeli --}}
        <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-2">
                <span></span>
                <h2 class="font-bold text-gray-900 text-sm">Hubungi Pembeli</h2>
            </div>
            <div class="p-5">
                <p class="text-xs text-gray-500 mb-4">Konfirmasi pembayaran atau update info pengiriman via WhatsApp.</p>
                @php
                    $adminMsg = urlencode("Halo {$order->user->name}!\n\nIni konfirmasi pesanan kamu di Aquamerce:\n\n📋 *No. Order:* {$order->order_number}\n✅ *Status:* {$order->status_label}\n\nMohon segera lakukan pembayaran / konfirmasi. Terima kasih! 🙏");
                    $waLink = "https://wa.me/?text={$adminMsg}";
                @endphp
                <a href="{{ $waLink }}" target="_blank"
                   class="flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#128C7E] text-white
                          py-2.5 rounded-xl text-sm font-bold transition-all">
                    <svg class="w-4 h-4" fill="white" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    Chat {{ $order->user->name ?? 'Pembeli' }}
                </a>
            </div>
        </div>
    </div>
</div>

@endsection