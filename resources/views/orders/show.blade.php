@extends('layouts.app')

@section('title', 'Pesanan ' . $order->order_number)

@section('content')

<div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <h1 class="text-xl font-extrabold text-gray-900">Detail Pesanan</h1>
            <p class="font-mono text-emerald-700 font-bold mt-1">{{ $order->order_number }}</p>
            <p class="text-sm text-gray-400 mt-0.5">{{ $order->created_at->format('d F Y, H:i') }} WIB</p>
        </div>
        <a href="{{ route('orders.index') }}"
           class="text-sm text-emerald-700 font-semibold hover:text-emerald-800 flex items-center gap-1 transition-colors">
            ← Riwayat
        </a>
    </div>

    {{-- ── PROGRESS STEPS ── --}}
    <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-4">
        <h2 class="font-bold text-gray-900 text-sm mb-5">Status Pesanan</h2>

        @php
            $steps = [
                ['key' => 'pending',    'label' => 'Diterima',  'icon' => '📋'],
                ['key' => 'diproses',   'label' => 'Diproses',  'icon' => '⚙️'],
                ['key' => 'dikemas',    'label' => 'Dikemas',   'icon' => '📦'],
                ['key' => 'dikirim',    'label' => 'Dikirim',   'icon' => '🚚'],
                ['key' => 'selesai',    'label' => 'Selesai',   'icon' => '✅'],
            ];
            $statusOrder = ['pending'=>0,'diproses'=>1,'dikemas'=>2,'dikirim'=>3,'selesai'=>4];
            $currentOrder = $statusOrder[$order->status] ?? 0;
            $isCancelled  = $order->status === 'dibatalkan';
        @endphp

        @if($isCancelled)
            <div class="flex items-center justify-center gap-3 py-4 bg-red-50 border border-red-100 rounded-xl">
                <span class="text-2xl">❌</span>
                <div>
                    <p class="font-bold text-red-700">Pesanan Dibatalkan</p>
                    <p class="text-xs text-red-500">Pesanan ini telah dibatalkan.</p>
                </div>
            </div>
        @else
            <div class="flex items-center">
                @foreach($steps as $i => $step)
                    @php $done = $currentOrder >= $statusOrder[$step['key']]; @endphp
                    <div class="flex flex-col items-center gap-1.5 {{ $i < count($steps)-1 ? 'flex-1' : '' }}">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold
                                    transition-all duration-300 z-10
                                    {{ $done ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-400' }}
                                    {{ $order->status === $step['key'] ? 'ring-2 ring-emerald-500 ring-offset-2' : '' }}">
                            {{ $done ? '✓' : $step['icon'] }}
                        </div>
                        <p class="text-[10px] font-semibold text-center leading-tight
                                  {{ $done ? 'text-emerald-700' : 'text-gray-400' }}">
                            {{ $step['label'] }}
                        </p>
                    </div>
                    @if($i < count($steps) - 1)
                        <div class="h-0.5 flex-1 mx-1 mb-5 rounded-full
                                    {{ $currentOrder > $statusOrder[$step['key']] ? 'bg-emerald-400' : 'bg-gray-200' }}">
                        </div>
                    @endif
                @endforeach
            </div>
        @endif

        <div class="mt-4 text-center">
            <span class="inline-flex items-center gap-1.5 text-sm font-bold px-4 py-2 rounded-full border {{ $order->status_class }}">
                {{ $order->status_emoji }} {{ $order->status_label }}
            </span>
        </div>
    </div>

    {{-- ── PRODUK ── --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden mb-4">
        <div class="px-5 py-4 border-b border-gray-100 font-bold text-gray-900 text-sm">🛒 Produk Dipesan</div>
        <div class="divide-y divide-gray-50">
            @foreach($order->items as $item)
                <div class="flex items-center gap-4 px-5 py-4">
                    <div class="w-14 h-14 rounded-xl bg-gray-100 overflow-hidden flex-shrink-0">
                        @if($item->product && $item->product->primaryImage)
                            <img src="{{ asset('storage/'.$item->product->primaryImage->image_path) }}"
                                 class="w-full h-full object-cover" alt="">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-200 text-xl">📦</div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-gray-900 text-sm">{{ $item->product_name }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $item->quantity }} × Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                    </div>
                    <p class="font-bold text-gray-900 flex-shrink-0">
                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                    </p>
                </div>
            @endforeach
        </div>
        {{-- Pricing --}}
        <div class="px-5 py-4 bg-gray-50 border-t border-gray-100 space-y-2">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal</span><span class="font-semibold">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-gray-600">
                <span>Ongkos Kirim</span>
                @if($order->shipping_cost == 0)
                    <span class="font-semibold text-emerald-600">GRATIS</span>
                @else
                    <span class="font-semibold">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                @endif
            </div>
            <div class="flex justify-between text-base font-extrabold text-gray-900 border-t border-gray-200 pt-2">
                <span>Total</span><span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    {{-- ── ALAMAT + WA ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
        <div class="bg-white border border-gray-200 rounded-2xl p-5">
            <h3 class="font-bold text-gray-900 text-sm mb-3">📍 Alamat Pengiriman</h3>
            <p class="text-sm text-gray-700 leading-relaxed">{{ $order->shipping_address }}</p>
            @if($order->notes)
                <div class="mt-3 bg-amber-50 border border-amber-100 rounded-xl p-3">
                    <p class="text-xs text-amber-800"><strong>Catatan:</strong> {{ $order->notes }}</p>
                </div>
            @endif
        </div>

        <div class="bg-white border border-gray-200 rounded-2xl p-5">
            <h3 class="font-bold text-gray-900 text-sm mb-3">💬 Butuh Bantuan?</h3>
            <p class="text-xs text-gray-500 mb-4 leading-relaxed">
                Tanya status pesanan, konfirmasi pembayaran, atau info pengiriman langsung ke admin Aquamerce.
            </p>
            <a href="{{ $waUrl }}" target="_blank"
               class="flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#128C7E] text-white
                      py-3 rounded-2xl font-bold text-sm transition-all hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="white" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                </svg>
                Chat Admin via WhatsApp
            </a>
            <p class="text-[10px] text-gray-400 text-center mt-2">+62 878-7681-5066</p>
        </div>
    </div>
</div>

@endsection